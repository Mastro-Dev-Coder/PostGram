Add-Type -AssemblyName System.Drawing

$root = Split-Path -Parent $PSScriptRoot
$outDir = Join-Path $root 'public/codester-demo/final'
$logoPath = Join-Path $root 'storage/app/public/logos/logo.png'

if (!(Test-Path $outDir)) {
    New-Item -ItemType Directory -Path $outDir | Out-Null
}

function Save-CropResizeJpeg {
    param(
        [string]$InputPath,
        [string]$OutputPath,
        [int]$TargetWidth,
        [int]$TargetHeight,
        [int]$Quality = 92
    )

    if (!(Test-Path $InputPath)) { return }

    $image = [System.Drawing.Image]::FromFile($InputPath)
    try {
        $srcW = [double]$image.Width
        $srcH = [double]$image.Height
        $srcRatio = $srcW / $srcH
        $dstRatio = [double]$TargetWidth / [double]$TargetHeight

        if ($srcRatio -gt $dstRatio) {
            $cropH = $srcH
            $cropW = $srcH * $dstRatio
        }
        else {
            $cropW = $srcW
            $cropH = $srcW / $dstRatio
        }

        $cropX = [int](($srcW - $cropW) / 2)
        $cropY = [int](($srcH - $cropH) / 2)

        $bmp = New-Object System.Drawing.Bitmap($TargetWidth, $TargetHeight)
        try {
            $g = [System.Drawing.Graphics]::FromImage($bmp)
            try {
                $g.InterpolationMode = [System.Drawing.Drawing2D.InterpolationMode]::HighQualityBicubic
                $g.SmoothingMode = [System.Drawing.Drawing2D.SmoothingMode]::AntiAlias
                $g.PixelOffsetMode = [System.Drawing.Drawing2D.PixelOffsetMode]::HighQuality
                $g.CompositingQuality = [System.Drawing.Drawing2D.CompositingQuality]::HighQuality

                $srcRect = New-Object System.Drawing.Rectangle($cropX, $cropY, [int]$cropW, [int]$cropH)
                $dstRect = New-Object System.Drawing.Rectangle(0, 0, $TargetWidth, $TargetHeight)
                $g.DrawImage($image, $dstRect, $srcRect, [System.Drawing.GraphicsUnit]::Pixel)
            }
            finally {
                $g.Dispose()
            }

            $encoder = [System.Drawing.Imaging.ImageCodecInfo]::GetImageEncoders() | Where-Object { $_.MimeType -eq 'image/jpeg' }
            $params = New-Object System.Drawing.Imaging.EncoderParameters(1)
            $params.Param[0] = New-Object System.Drawing.Imaging.EncoderParameter([System.Drawing.Imaging.Encoder]::Quality, [long]$Quality)
            $bmp.Save($OutputPath, $encoder, $params)
        }
        finally {
            $bmp.Dispose()
        }
    }
    finally {
        $image.Dispose()
    }
}

function Save-CollageJpeg {
    param(
        [string[]]$InputPaths,
        [string]$OutputPath,
        [int]$Width = 1280,
        [int]$Height = 720
    )

    $valid = $InputPaths | Where-Object { Test-Path $_ } | Select-Object -First 4
    if ($valid.Count -lt 1) { return }

    $canvas = New-Object System.Drawing.Bitmap($Width, $Height)
    $g = [System.Drawing.Graphics]::FromImage($canvas)
    try {
        $g.SmoothingMode = [System.Drawing.Drawing2D.SmoothingMode]::AntiAlias
        $g.InterpolationMode = [System.Drawing.Drawing2D.InterpolationMode]::HighQualityBicubic
        $g.Clear([System.Drawing.Color]::FromArgb(17, 24, 39))

        $cols = 2
        $rows = 2
        $gap = 14
        $tileW = [int](($Width - ($gap * ($cols + 1))) / $cols)
        $tileH = [int](($Height - ($gap * ($rows + 1))) / $rows)

        for ($i = 0; $i -lt [Math]::Min($valid.Count, 4); $i++) {
            $row = [int]($i / 2)
            $col = $i % 2
            $x = $gap + ($col * ($tileW + $gap))
            $y = $gap + ($row * ($tileH + $gap))

            $img = [System.Drawing.Image]::FromFile($valid[$i])
            try {
                $g.DrawImage($img, (New-Object System.Drawing.Rectangle($x, $y, $tileW, $tileH)))
                $pen = New-Object System.Drawing.Pen([System.Drawing.Color]::FromArgb(180, 255, 255, 255), 2)
                try { $g.DrawRectangle($pen, $x, $y, $tileW, $tileH) } finally { $pen.Dispose() }
            }
            finally {
                $img.Dispose()
            }
        }

        $encoder = [System.Drawing.Imaging.ImageCodecInfo]::GetImageEncoders() | Where-Object { $_.MimeType -eq 'image/jpeg' }
        $params = New-Object System.Drawing.Imaging.EncoderParameters(1)
        $params.Param[0] = New-Object System.Drawing.Imaging.EncoderParameter([System.Drawing.Imaging.Encoder]::Quality, [long]92)
        $canvas.Save($OutputPath, $encoder, $params)
    }
    finally {
        $g.Dispose()
        $canvas.Dispose()
    }
}

function Save-CodesterBanner {
    param(
        [string]$BackdropPath,
        [string]$OutputPath,
        [string]$LogoPath
    )

    $w = 590
    $h = 300

    $canvas = New-Object System.Drawing.Bitmap($w, $h)
    $g = [System.Drawing.Graphics]::FromImage($canvas)

    try {
        $g.SmoothingMode = [System.Drawing.Drawing2D.SmoothingMode]::AntiAlias
        $g.InterpolationMode = [System.Drawing.Drawing2D.InterpolationMode]::HighQualityBicubic

        $bgRect = New-Object System.Drawing.Rectangle(0, 0, $w, $h)
        $gradient = New-Object System.Drawing.Drawing2D.LinearGradientBrush(
            $bgRect,
            [System.Drawing.Color]::FromArgb(21, 34, 56),
            [System.Drawing.Color]::FromArgb(7, 112, 155),
            15
        )
        try { $g.FillRectangle($gradient, $bgRect) } finally { $gradient.Dispose() }

        if (Test-Path $BackdropPath) {
            $img = [System.Drawing.Image]::FromFile($BackdropPath)
            try {
                $shotRect = New-Object System.Drawing.Rectangle(285, 34, 280, 232)
                $g.DrawImage($img, $shotRect)
                $borderPen = New-Object System.Drawing.Pen([System.Drawing.Color]::FromArgb(230, 255, 255, 255), 2)
                try { $g.DrawRectangle($borderPen, $shotRect) } finally { $borderPen.Dispose() }
            }
            finally {
                $img.Dispose()
            }
        }

        if (Test-Path $LogoPath) {
            $logo = [System.Drawing.Image]::FromFile($LogoPath)
            try { $g.DrawImage($logo, (New-Object System.Drawing.Rectangle(28, 34, 62, 62))) }
            finally { $logo.Dispose() }
        }

        $titleFont = New-Object System.Drawing.Font('Segoe UI Semibold', 30, [System.Drawing.FontStyle]::Bold)
        $subFont = New-Object System.Drawing.Font('Segoe UI', 12, [System.Drawing.FontStyle]::Regular)
        $labelFont = New-Object System.Drawing.Font('Segoe UI', 10, [System.Drawing.FontStyle]::Bold)

        try {
            $whiteBrush = [System.Drawing.Brushes]::White
            $mutedBrush = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(230, 230, 239, 247))
            $pillBrush = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(50, 255, 255, 255))
            try {
                $g.DrawString('Postgram', $titleFont, $whiteBrush, 28, 105)
                $g.DrawString('Laravel Social Network Script', $subFont, $mutedBrush, 30, 155)
                $pillRect = New-Object System.Drawing.Rectangle(30, 194, 178, 34)
                $g.FillRectangle($pillBrush, $pillRect)
                $g.DrawString('Demo Images Ready', $labelFont, $whiteBrush, 42, 202)
            }
            finally {
                $mutedBrush.Dispose()
                $pillBrush.Dispose()
            }
        }
        finally {
            $titleFont.Dispose(); $subFont.Dispose(); $labelFont.Dispose()
        }

        $encoder = [System.Drawing.Imaging.ImageCodecInfo]::GetImageEncoders() | Where-Object { $_.MimeType -eq 'image/jpeg' }
        $params = New-Object System.Drawing.Imaging.EncoderParameters(1)
        $params.Param[0] = New-Object System.Drawing.Imaging.EncoderParameter([System.Drawing.Imaging.Encoder]::Quality, [long]92)
        $canvas.Save($OutputPath, $encoder, $params)
    }
    finally {
        $g.Dispose(); $canvas.Dispose()
    }
}

$postImages = Get-ChildItem (Join-Path $root 'storage/app/public/posts') -File | Sort-Object LastWriteTime -Descending | Select-Object -First 5
$storyImages = Get-ChildItem (Join-Path $root 'storage/app/public/stories') -File | Sort-Object LastWriteTime -Descending | Select-Object -First 5
$videoThumbs = Get-ChildItem (Join-Path $root 'storage/app/public/video_thumbs/posts') -File | Sort-Object LastWriteTime -Descending | Select-Object -First 3

if ($postImages.Count -gt 0) {
    Save-CropResizeJpeg -InputPath $postImages[0].FullName -OutputPath (Join-Path $outDir 'screenshot-01-feed-1280x720.jpg') -TargetWidth 1280 -TargetHeight 720
}
if ($postImages.Count -gt 1) {
    Save-CropResizeJpeg -InputPath $postImages[1].FullName -OutputPath (Join-Path $outDir 'screenshot-02-post-1280x720.jpg') -TargetWidth 1280 -TargetHeight 720
}
if ($storyImages.Count -gt 0) {
    Save-CropResizeJpeg -InputPath $storyImages[0].FullName -OutputPath (Join-Path $outDir 'screenshot-03-stories-1280x720.jpg') -TargetWidth 1280 -TargetHeight 720
    Save-CropResizeJpeg -InputPath $storyImages[0].FullName -OutputPath (Join-Path $outDir 'screenshot-06-mobile-story-900x1600.jpg') -TargetWidth 900 -TargetHeight 1600
}
if ($videoThumbs.Count -gt 0) {
    Save-CropResizeJpeg -InputPath $videoThumbs[0].FullName -OutputPath (Join-Path $outDir 'screenshot-04-reels-1280x720.jpg') -TargetWidth 1280 -TargetHeight 720
}
if ($postImages.Count -gt 2) {
    Save-CropResizeJpeg -InputPath $postImages[2].FullName -OutputPath (Join-Path $outDir 'screenshot-05-profile-1280x720.jpg') -TargetWidth 1280 -TargetHeight 720
}

$collageSources = @($postImages.FullName + $storyImages.FullName + $videoThumbs.FullName)
Save-CollageJpeg -InputPaths $collageSources -OutputPath (Join-Path $outDir 'screenshot-07-gallery-collage-1280x720.jpg')

$bannerBackdrop = if ($postImages.Count -gt 0) { $postImages[0].FullName } else { $null }
Save-CodesterBanner -BackdropPath $bannerBackdrop -OutputPath (Join-Path $outDir 'codester-main-590x300.jpg') -LogoPath $logoPath

if ($postImages.Count -gt 0) {
    Save-CropResizeJpeg -InputPath $postImages[0].FullName -OutputPath (Join-Path $outDir 'codester-social-1200x630.jpg') -TargetWidth 1200 -TargetHeight 630
}
if (Test-Path $logoPath) {
    Save-CropResizeJpeg -InputPath $logoPath -OutputPath (Join-Path $outDir 'codester-thumb-80x80.jpg') -TargetWidth 80 -TargetHeight 80
}

Get-ChildItem $outDir | Select-Object Name, Length | Sort-Object Name | Format-Table -AutoSize
