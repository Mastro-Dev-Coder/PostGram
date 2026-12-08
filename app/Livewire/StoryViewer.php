<?php

namespace App\Livewire;

use App\Models\Advertisement;
use App\Models\Story;
use App\Models\StoryView;
use App\Models\StoryLike;
use App\Services\SettingsHelper;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class StoryViewer extends Component
{
    public $stories = [];
    public $currentIndex = 0;
    public $showing = false;
    public $isPaused = false;
    public $speedMultiplier = 1;
    public $storyDuration = 15;
    public $viewedStoryIds = [];
    public $replyMessage = '';
    public $replyImage = null;
    public $sendingReply = false;
    public $isArchivedMode = false;

    protected $listeners = [
        'openStories' => 'openStories',
        'openArchivedStory' => 'openArchivedStory',
        'nextStory' => 'nextStory',
        'prevStory' => 'prevStory',
        'closeViewer' => 'closeViewer',
        'markViewed' => 'markStoryViewed',
        'pause' => 'pause',
        'resume' => 'resume',
        'increaseSpeed' => 'increaseSpeed',
        'decreaseSpeed' => 'decreaseSpeed',
        'toggleLike' => 'toggleLike',
        'sendReply' => 'sendReply',
        'updatedReplyImage' => 'updatedReplyImage',
    ];

    public function openStories($storyIds, $skipExpiryCheck = false)
    {
        $userId = Auth::id();

        if (!$skipExpiryCheck) {
            Story::archiveExpired();
        }

        $orderedIds = collect($storyIds)
            ->map(fn($id) => (int) $id)
            ->filter(fn($id) => $id > 0)
            ->unique()
            ->values();

        if ($orderedIds->isEmpty()) {
            $this->showing = false;
            $this->stories = [];
            $this->currentIndex = 0;
            $this->isPaused = false;
            $this->speedMultiplier = 1;
            $this->replyMessage = '';
            $this->replyImage = null;
            return;
        }

        $query = Story::whereIn('id', $orderedIds)
            ->visibleTo($userId)
            ->with(['user', 'likes', 'replies']);

        if (!$skipExpiryCheck) {
            $query->where('is_archived', false)
                  ->where('expires_at', '>', now());
        }

        $stories = $query->get();

        // Keep the exact order requested by the client (used by modal + mini carousel).
        $positions = $orderedIds->flip();
        $stories = $stories
            ->sortBy(fn($story) => $positions->get((int) $story->id, PHP_INT_MAX))
            ->values();

        $visibleStoryIds = $stories->pluck('id')->toArray();

        $viewedStoryIds = StoryView::whereIn('story_id', $visibleStoryIds)
            ->where('user_id', $userId)
            ->pluck('story_id')
            ->toArray();

        if ($stories->isEmpty()) {
            $this->showing = false;
            $this->stories = [];
            $this->currentIndex = 0;
            $this->isPaused = false;
            $this->speedMultiplier = 1;
            $this->replyMessage = '';
            $this->replyImage = null;
            return;
        }

        $storyAds = Advertisement::active()->forPlacement('stories')->orderBy('sort_order')->get();

        $this->stories = $stories->map(function ($story) use ($userId) {
            $storyArray = $story->toArray();
            $storyArray['is_own_story'] = $story->user_id === $userId;
            $storyArray['is_liked'] = StoryLike::hasLiked($story->id, $userId);
            $storyArray['likes_count'] = $story->likes->count();
            $storyArray['replies_count'] = $story->replies->count();
            $storyArray['can_reply'] = $story->canUserReply($userId);
            $storyArray['is_archived'] = $story->is_archived;
            $storyArray['is_ad'] = false;
            $storyArray['is_template'] = $story->is_template;

            // Calcola la durata della storia in base al tipo di media
            $storyArray['duration'] = 15; // default
            if ($story->media_type === 'video') {
                $storyArray['duration'] = 60; // video max 60s
            } elseif (!empty($story->music_preview_url)) {
                $storyArray['duration'] = 30; // musica 30s
            } elseif (!empty($story->note)) {
                $storyArray['duration'] = 5; // note 5s
            }

            return $storyArray;
        })->toArray();

        // Inject ads every N stories
        if ($storyAds->isNotEmpty()) {
            $adInterval = max(3, (int) floor(count($this->stories) / ($storyAds->count() + 1)));
            $adIndex = 0;
            $injected = [];
            foreach ($this->stories as $i => $story) {
                $injected[] = $story;
                if (($i + 1) % $adInterval === 0 && $adIndex < $storyAds->count()) {
                    $ad = $storyAds[$adIndex];
                    $injected[] = [
                        'id' => -($adIndex + 1),
                        'is_ad' => true,
                        'image' => $ad->image,
                        'link' => $ad->link,
                        'title' => $ad->title,
                        'duration' => 8,
                        'user' => [
                            'id' => 0,
                            'name' => 'Sponsorizzato',
                            'username' => 'sponsorizzato',
                            'avatar' => '',
                        ],
                    ];
                    $adIndex++;
                }
            }
            $this->stories = $injected;
        }
        $this->viewedStoryIds = $viewedStoryIds;
        $this->isArchivedMode = false;

        $this->currentIndex = 0;
        $this->showing = true;
        $this->isPaused = false;
        $this->speedMultiplier = 1;
        $this->replyMessage = '';
        $this->replyImage = null;

        $this->markCurrentAsViewed();

        $this->dispatch('story-opened');
    }

    /**
     * Apre una singola storia archiviata
     */
    public function openArchivedStory($storyId)
    {
        $story = Story::where('id', $storyId)
            ->where('is_archived', true)
            ->with(['user'])
            ->firstOrFail();

        $userId = Auth::id();

        // Verifica che l'utente possa vedere questa storia archiviata
        if ($story->user_id !== $userId) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'Non hai permesso di visualizzare questa storia.'
            ]);
            return;
        }

        $storyArray = $story->toArray();
        $storyArray['is_own_story'] = true;
        $storyArray['is_liked'] = false;
        $storyArray['likes_count'] = $story->likes->count();
        $storyArray['replies_count'] = $story->replies->count();
        $storyArray['can_reply'] = true;
        $storyArray['is_archived'] = true;

        $this->stories = [$storyArray];
        $this->viewedStoryIds = [];
        $this->isArchivedMode = true;

        $this->currentIndex = 0;
        $this->showing = true;
        $this->isPaused = false;
        $this->speedMultiplier = 1;
        $this->replyMessage = '';
        $this->replyImage = null;

        $this->dispatch('story-opened');
    }

    public function markCurrentAsViewed()
    {
        if (empty($this->stories[$this->currentIndex])) {
            return;
        }

        if (!empty($this->stories[$this->currentIndex]['is_ad'])) {
            return;
        }

        $storyId = $this->stories[$this->currentIndex]['id'];
        $userId = Auth::id();

        // Check if already viewed and create if not
        $existingView = StoryView::where('story_id', $storyId)
            ->where('user_id', $userId)
            ->first();

        if (!$existingView) {
            StoryView::create([
                'story_id' => $storyId,
                'user_id' => $userId
            ]);
        }

        // Add to viewedStoryIds if not already there
        if (!in_array($storyId, $this->viewedStoryIds)) {
            $this->viewedStoryIds[] = $storyId;
            $this->dispatch('story-opened');
        }
    }

    public function nextStory()
    {
        if ($this->currentIndex < count($this->stories) - 1) {
            $this->currentIndex++;
            $this->markCurrentAsViewed();
            $this->resetReply();
            $this->dispatch('story-opened');
        } else {
            $this->closeViewer();
        }
    }

    public function markStoryViewed($storyId)
    {
        if (!in_array($storyId, $this->viewedStoryIds)) {
            $this->viewedStoryIds[] = $storyId;
        }
    }

    public function prevStory()
    {
        if ($this->currentIndex > 0) {
            $this->currentIndex--;
            $this->resetReply();
            $this->dispatch('story-opened');
        }
    }

    public function closeViewer()
    {
        $viewedIds = array_values(array_unique($this->viewedStoryIds));

        $allStoryIds = collect($this->stories)->pluck('id')->filter(fn($id) => $id > 0)->toArray();
        if (!empty($allStoryIds)) {
            $freshViewed = StoryView::whereIn('story_id', $allStoryIds)
                ->where('user_id', Auth::id())
                ->pluck('story_id')
                ->toArray();
            $viewedIds = array_values(array_unique(array_merge($viewedIds, $freshViewed)));
        }

        $this->showing = false;
        $this->stories = [];
        $this->currentIndex = 0;
        $this->isPaused = false;
        $this->speedMultiplier = 1;
        $this->resetReply();
        $this->viewedStoryIds = [];

        $this->dispatch('stories-viewed-updated', viewedStoryIds: $viewedIds);
    }


    public function pause()
    {
        $this->isPaused = true;
    }

    public function resume()
    {
        $this->isPaused = false;
    }

    public function increaseSpeed()
    {
        if ($this->speedMultiplier < 4) {
            $this->speedMultiplier *= 2;
        }
    }

    public function decreaseSpeed()
    {
        if ($this->speedMultiplier > 0.5) {
            $this->speedMultiplier /= 2;
        }
    }

    /**
     * Toggle like per la storia corrente
     */
    public function toggleLike()
    {
        if (empty($this->stories[$this->currentIndex])) {
            return;
        }

        if (!empty($this->stories[$this->currentIndex]['is_ad'])) {
            return;
        }

        $storyId = $this->stories[$this->currentIndex]['id'];
        $userId = Auth::id();

        $isLiked = StoryLike::toggle($storyId, $userId);

        // Aggiorna lo stato locale
        $this->stories[$this->currentIndex]['is_liked'] = $isLiked;
        $this->stories[$this->currentIndex]['likes_count'] =
            ($this->stories[$this->currentIndex]['likes_count'] ?? 0) + ($isLiked ? 1 : -1);

        $this->dispatch('story-interaction-updated');
    }

    /**
     * Invia una risposta alla storia corrente
     */
    public function sendReply()
    {
        if (empty($this->stories[$this->currentIndex])) {
            return;
        }

        if (!empty($this->stories[$this->currentIndex]['is_ad'])) {
            return;
        }

        $storyId = $this->stories[$this->currentIndex]['id'];
        $userId = Auth::id();

        // Verifica se l'utente può rispondere
        $story = Story::find($storyId);
        if (!$story->canUserReply($userId)) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'Non puoi rispondere a questa storia. Segui prima l\'utente per account privati.'
            ]);
            return;
        }

        $this->sendingReply = true;

        try {
            $response = Http::withToken(request()->session()->token())
                ->timeout(30)
                ->post(route('stories.reply', ['story' => $storyId]), [
                    'message' => $this->replyMessage,
                ]);

            if ($response->successful()) {
                $this->dispatch('notify', [
                    'type' => 'success',
                    'message' => 'Risposta inviata!'
                ]);
                $this->resetReply();
            } else {
                $error = $response->json();
                $this->dispatch('notify', [
                    'type' => 'error',
                    'message' => $error['error'] ?? 'Errore nell\'invio della risposta'
                ]);
            }
        } catch (\Exception $e) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'Errore: ' . $e->getMessage()
            ]);
        }

        $this->sendingReply = false;
    }

    /**
     * Aggiorna l'immagine della risposta
     */
    public function updatedReplyImage($file)
    {
        if ($file) {
            $this->replyImage = $file;
        }
    }

    /**
     * Resetta il form di risposta
     */
    private function resetReply()
    {
        $this->replyMessage = '';
        $this->replyImage = null;
    }

    #[Computed]
    public function currentStory()
    {
        return $this->stories[$this->currentIndex] ?? null;
    }

    #[Computed]
    public function progressBars()
    {
        $userId = Auth::id();
        return collect($this->stories)->map(function ($story, $index) use ($userId) {
            $isViewed = in_array($story['id'], $this->viewedStoryIds) ||
                isset($story['is_viewed']) && $story['is_viewed'];
            return [
                'id' => $story['id'],
                'viewed' => $isViewed,
                'current' => $index === $this->currentIndex,
                'completed' => $index < $this->currentIndex || $isViewed,
            ];
        })->toArray();
    }

    #[Computed]
    public function speedLabel()
    {
        return match (true) {
            $this->speedMultiplier >= 4 => '4x',
            $this->speedMultiplier >= 2 => '2x',
            $this->speedMultiplier >= 1 => '1x',
            $this->speedMultiplier >= 0.5 => '0.5x',
            default => '0.25x',
        };
    }

    #[Computed]
    public function replyEnabled()
    {
        return SettingsHelper::storiesReplyEnabled();
    }

    #[Computed]
    public function likeEnabled()
    {
        return SettingsHelper::storiesLikeEnabled();
    }

    #[Computed]
    public function maxReplyLength()
    {
        return SettingsHelper::storiesMaxReplyLength();
    }

    public function render()
    {
        return view('livewire.story-viewer');
    }
}
