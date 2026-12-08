Add-Type -AssemblyName System.Drawing

$root = Split-Path -Parent $PSScriptRoot
$inDir = Join-Path $root 'public/codester-demo/professional'
$outDir = Join-Path $root 'public/codester-demo/professional-final'
$logoPath = Join-Path $root 'storage/app/public/logos/logo.png'

if (!(Test-Path $outDir)) { New-Item -ItemType Directory -Path $outDir | Out-Null }

function Save-CropResizeJpeg {
    param([string]$InputPath,[string]$OutputPath,[int]$TargetWidth,[int]$TargetHeight,[int]$Quality=92)
    if (!(Test-Path $InputPath)) { return }
    $image = [System.Drawing.Image]::FromFile($InputPath)
    try {
        $srcW = [double]$image.Width; $srcH = [double]$image.Height
        $srcRatio = $srcW / $srcH; $dstRatio = [double]$TargetWidth / [double]$TargetHeight
        if ($srcRatio -gt $dstRatio) { $cropH = $srcH; $cropW = $srcH * $dstRatio } else { $cropW = $srcW; $cropH = $srcW / $dstRatio }
        $cropX = [int](($srcW - $cropW) / 2); $cropY = [int](($srcH - $cropH) / 2)

        $bmp = New-Object System.Drawing.Bitmap($TargetWidth, $TargetHeight)
        try {
            $g = [System.Drawing.Graphics]::FromImage($bmp)
            try {
                $g.InterpolationMode = [System.Drawing.Drawing2D.InterpolationMode]::HighQualityBicubic
                $g.SmoothingMode = [System.Drawing.Drawing2D.SmoothingMode]::AntiAlias
                $g.PixelOffsetMode = [System.Drawing.Drawing2D.PixelOffsetMode]::HighQuality
                $g.CompositingQuality = [System.Drawing.Drawing2D.CompositingQuality]::HighQuality
                $g.DrawImage($image, (New-Object System.Drawing.Rectangle(0,0,$TargetWidth,$TargetHeight)), (New-Object System.Drawing.Rectangle([int]$cropX,[int]$cropY,[int]$cropW,[int]$cropH)), [System.Drawing.GraphicsUnit]::Pixel)
            } finally { $g.Dispose() }

            $encoder = [System.Drawing.Imaging.ImageCodecInfo]::GetImageEncoders() | Where-Object { $_.MimeType -eq 'image/jpeg' }
            $params = New-Object System.Drawing.Imaging.EncoderParameters(1)
            $params.Param[0] = New-Object System.Drawing.Imaging.EncoderParameter([System.Drawing.Imaging.Encoder]::Quality, [long]$Quality)
            $bmp.Save($OutputPath, $encoder, $params)
        } finally { $bmp.Dispose() }
    } finally { $image.Dispose() }
}

$desktop = @(
    '01-feed-desktop.png',
    '02-explore-desktop.png',
    '03-reels-desktop.png',
    '04-stories-create-desktop.png',
    '05-profile-desktop.png',
    '06-messages-desktop.png',
    '07-settings-desktop.png',
    '08-stats-desktop.png'
)

$i = 1
foreach ($name in $desktop) {
    $src = Join-Path $inDir $name
    $dst = Join-Path $outDir ("screenshot-{0:d2}-desktop-1280x720.jpg" -f $i)
    Save-CropResizeJpeg -InputPath $src -OutputPath $dst -TargetWidth 1280 -TargetHeight 720
    $i++
}

Save-CropResizeJpeg -InputPath (Join-Path $inDir '09-feed-mobile.png') -OutputPath (Join-Path $outDir 'screenshot-09-mobile-feed-900x1600.jpg') -TargetWidth 900 -TargetHeight 1600
Save-CropResizeJpeg -InputPath (Join-Path $inDir '10-reels-mobile.png') -OutputPath (Join-Path $outDir 'screenshot-10-mobile-reels-900x1600.jpg') -TargetWidth 900 -TargetHeight 1600
Save-CropResizeJpeg -InputPath (Join-Path $inDir '11-profile-mobile.png') -OutputPath (Join-Path $outDir 'screenshot-11-mobile-profile-900x1600.jpg') -TargetWidth 900 -TargetHeight 1600

Save-CropResizeJpeg -InputPath (Join-Path $inDir '01-feed-desktop.png') -OutputPath (Join-Path $outDir 'codester-main-590x300.jpg') -TargetWidth 590 -TargetHeight 300
Save-CropResizeJpeg -InputPath (Join-Path $inDir '01-feed-desktop.png') -OutputPath (Join-Path $outDir 'codester-social-1200x630.jpg') -TargetWidth 1200 -TargetHeight 630
if (Test-Path $logoPath) {
    Save-CropResizeJpeg -InputPath $logoPath -OutputPath (Join-Path $outDir 'codester-thumb-80x80.jpg') -TargetWidth 80 -TargetHeight 80
}

Get-ChildItem $outDir | Select-Object Name,Length | Sort-Object Name | Format-Table -AutoSize
