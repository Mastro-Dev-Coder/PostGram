$ErrorActionPreference = 'Stop'
$ProgressPreference = 'SilentlyContinue'

$root = Split-Path -Parent $PSScriptRoot
$publicDir = Join-Path $root 'storage\app\public'

function Download-File {
    param(
        [Parameter(Mandatory = $true)][string]$Url,
        [Parameter(Mandatory = $true)][string]$OutFile
    )

    $headers = @{
        'User-Agent' = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/123.0.0.0 Safari/537.36'
        'Accept' = '*/*'
    }

    $maxAttempts = 3
    for ($attempt = 1; $attempt -le $maxAttempts; $attempt++) {
        try {
            Invoke-WebRequest -Uri $Url -OutFile $OutFile -Headers $headers
            $size = (Get-Item $OutFile).Length
            if ($size -gt 0) {
                return
            }
        } catch {
            if ($attempt -eq $maxAttempts) {
                throw
            }
            Start-Sleep -Seconds 1
        }
    }

    throw "Download failed for $Url"
}

$assets = @{
    'avatar' = @(
        @{ file = 'demo_free_avatar_01.jpg'; url = 'https://images.pexels.com/photos/415829/pexels-photo-415829.jpeg?auto=compress&cs=tinysrgb&w=1200' }
        @{ file = 'demo_free_avatar_02.jpg'; url = 'https://images.pexels.com/photos/220453/pexels-photo-220453.jpeg?auto=compress&cs=tinysrgb&w=1200' }
        @{ file = 'demo_free_avatar_03.jpg'; url = 'https://images.pexels.com/photos/774909/pexels-photo-774909.jpeg?auto=compress&cs=tinysrgb&w=1200' }
        @{ file = 'demo_free_avatar_04.jpg'; url = 'https://images.pexels.com/photos/614810/pexels-photo-614810.jpeg?auto=compress&cs=tinysrgb&w=1200' }
        @{ file = 'demo_free_avatar_05.jpg'; url = 'https://images.pexels.com/photos/733872/pexels-photo-733872.jpeg?auto=compress&cs=tinysrgb&w=1200' }
        @{ file = 'demo_free_avatar_06.jpg'; url = 'https://images.pexels.com/photos/91227/pexels-photo-91227.jpeg?auto=compress&cs=tinysrgb&w=1200' }
    )
    'posts' = @(
        @{ file = 'demo_free_post_01.jpg'; url = 'https://images.pexels.com/photos/2102416/pexels-photo-2102416.jpeg?auto=compress&cs=tinysrgb&w=1600' }
        @{ file = 'demo_free_post_02.jpg'; url = 'https://images.pexels.com/photos/307006/pexels-photo-307006.jpeg?auto=compress&cs=tinysrgb&w=1600' }
        @{ file = 'demo_free_post_03.jpg'; url = 'https://images.pexels.com/photos/1174732/pexels-photo-1174732.jpeg?auto=compress&cs=tinysrgb&w=1600' }
        @{ file = 'demo_free_post_04.jpg'; url = 'https://images.pexels.com/photos/3184291/pexels-photo-3184291.jpeg?auto=compress&cs=tinysrgb&w=1600' }
        @{ file = 'demo_free_post_05.jpg'; url = 'https://images.pexels.com/photos/2387873/pexels-photo-2387873.jpeg?auto=compress&cs=tinysrgb&w=1600' }
        @{ file = 'demo_free_post_06.jpg'; url = 'https://images.pexels.com/photos/3408744/pexels-photo-3408744.jpeg?auto=compress&cs=tinysrgb&w=1600' }
        @{ file = 'demo_free_post_07.jpg'; url = 'https://images.pexels.com/photos/33109/fall-autumn-red-season.jpg?auto=compress&cs=tinysrgb&w=1600' }
        @{ file = 'demo_free_post_08.jpg'; url = 'https://images.pexels.com/photos/1545743/pexels-photo-1545743.jpeg?auto=compress&cs=tinysrgb&w=1600' }
        @{ file = 'demo_free_post_09.jpg'; url = 'https://images.pexels.com/photos/2047905/pexels-photo-2047905.jpeg?auto=compress&cs=tinysrgb&w=1600' }
        @{ file = 'demo_free_post_10.jpg'; url = 'https://images.pexels.com/photos/3792581/pexels-photo-3792581.jpeg?auto=compress&cs=tinysrgb&w=1600' }
        @{ file = 'demo_free_post_11.jpg'; url = 'https://images.pexels.com/photos/268533/pexels-photo-268533.jpeg?auto=compress&cs=tinysrgb&w=1600' }
        @{ file = 'demo_free_post_12.jpg'; url = 'https://images.pexels.com/photos/936722/pexels-photo-936722.jpeg?auto=compress&cs=tinysrgb&w=1600' }
    )
    'stories' = @(
        @{ file = 'demo_free_story_01.jpg'; url = 'https://images.pexels.com/photos/3183197/pexels-photo-3183197.jpeg?auto=compress&cs=tinysrgb&w=1080' }
        @{ file = 'demo_free_story_02.jpg'; url = 'https://images.pexels.com/photos/1758144/pexels-photo-1758144.jpeg?auto=compress&cs=tinysrgb&w=1080' }
        @{ file = 'demo_free_story_03.jpg'; url = 'https://images.pexels.com/photos/196644/pexels-photo-196644.jpeg?auto=compress&cs=tinysrgb&w=1080' }
        @{ file = 'demo_free_story_04.jpg'; url = 'https://images.pexels.com/photos/167964/pexels-photo-167964.jpeg?auto=compress&cs=tinysrgb&w=1080' }
        @{ file = 'demo_free_story_05.jpg'; url = 'https://images.pexels.com/photos/1468379/pexels-photo-1468379.jpeg?auto=compress&cs=tinysrgb&w=1080' }
        @{ file = 'demo_free_story_06.jpg'; url = 'https://images.pexels.com/photos/3052361/pexels-photo-3052361.jpeg?auto=compress&cs=tinysrgb&w=1080' }
        @{ file = 'demo_free_story_07.jpg'; url = 'https://images.pexels.com/photos/3762810/pexels-photo-3762810.jpeg?auto=compress&cs=tinysrgb&w=1080' }
        @{ file = 'demo_free_story_08.jpg'; url = 'https://images.pexels.com/photos/1438072/pexels-photo-1438072.jpeg?auto=compress&cs=tinysrgb&w=1080' }
    )
    'videos' = @(
        @{ file = 'demo_free_reel_01.mp4'; url = 'https://videos.pexels.com/video-files/854152/854152-hd_1920_1080_24fps.mp4' }
        @{ file = 'demo_free_reel_02.mp4'; url = 'https://videos.pexels.com/video-files/4334576/4334576-sd_640_360_24fps.mp4' }
        @{ file = 'demo_free_reel_03.mp4'; url = 'https://videos.pexels.com/video-files/3326847/3326847-hd_1280_720_24fps.mp4' }
        @{ file = 'demo_free_reel_04.mp4'; url = 'https://videos.pexels.com/video-files/4540332/4540332-hd_1920_1080_25fps.mp4' }
        @{ file = 'demo_free_reel_05.mp4'; url = 'https://videos.pexels.com/video-files/7385122/7385122-uhd_2560_1440_30fps.mp4' }
        @{ file = 'demo_free_reel_06.mp4'; url = 'https://videos.pexels.com/video-files/7257789/7257789-hd_1920_1080_25fps.mp4' }
    )
    'video_thumbs\posts' = @(
        @{ file = 'demo_free_reel_thumb_01.jpg'; url = 'https://images.pexels.com/photos/842711/pexels-photo-842711.jpeg?auto=compress&cs=tinysrgb&w=1200' }
        @{ file = 'demo_free_reel_thumb_02.jpg'; url = 'https://images.pexels.com/photos/417173/pexels-photo-417173.jpeg?auto=compress&cs=tinysrgb&w=1200' }
        @{ file = 'demo_free_reel_thumb_03.jpg'; url = 'https://images.pexels.com/photos/2387418/pexels-photo-2387418.jpeg?auto=compress&cs=tinysrgb&w=1200' }
        @{ file = 'demo_free_reel_thumb_04.jpg'; url = 'https://images.pexels.com/photos/912110/pexels-photo-912110.jpeg?auto=compress&cs=tinysrgb&w=1200' }
        @{ file = 'demo_free_reel_thumb_05.jpg'; url = 'https://images.pexels.com/photos/3225517/pexels-photo-3225517.jpeg?auto=compress&cs=tinysrgb&w=1200' }
        @{ file = 'demo_free_reel_thumb_06.jpg'; url = 'https://images.pexels.com/photos/1488463/pexels-photo-1488463.jpeg?auto=compress&cs=tinysrgb&w=1200' }
    )
}

$downloaded = @()

foreach ($folder in $assets.Keys) {
    $targetDir = Join-Path $publicDir $folder
    if (!(Test-Path $targetDir)) {
        New-Item -ItemType Directory -Path $targetDir -Force | Out-Null
    }

    Get-ChildItem -Path $targetDir -File -Filter 'demo_free_*' -ErrorAction SilentlyContinue | Remove-Item -Force

    foreach ($item in $assets[$folder]) {
        $outFile = Join-Path $targetDir $item.file
        Write-Host "Downloading $($item.url) -> $outFile"
        Download-File -Url $item.url -OutFile $outFile
        $downloaded += [PSCustomObject]@{
            folder = $folder
            file = $item.file
            url = $item.url
            bytes = (Get-Item $outFile).Length
        }
    }
}

$sourcesFile = Join-Path $publicDir 'DEMO_ASSET_SOURCES.md'
$now = Get-Date -Format 'yyyy-MM-dd HH:mm:ss'

$content = @()
$content += '# Demo Asset Sources'
$content += ''
$content += "Generated: $now"
$content += ''
$content += 'These assets are downloaded from free stock sources and used for product demo screenshots.'
$content += ''
$content += '- Source: Pexels'
$content += '- License page: https://www.pexels.com/license/'
$content += '- Note: verify license terms before commercial redistribution of the packaged files.'
$content += ''
$content += '## Files'
$content += ''

foreach ($d in $downloaded) {
    $content += "- $($d.folder)/$($d.file) (`$($d.bytes)` bytes) <- $($d.url)"
}

$content -join "`r`n" | Set-Content -Path $sourcesFile -Encoding UTF8

Write-Host ''
Write-Host "Downloaded files: $($downloaded.Count)"
Write-Host "Sources file: $sourcesFile"
