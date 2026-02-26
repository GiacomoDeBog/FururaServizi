# Script per aggiornare i percorsi rimanenti

# Aggiorna il file navigation.php
$navFile = "template-parts\header\navigation.php"
if (Test-Path $navFile) {
    $content = Get-Content -Path $navFile -Raw
    $newContent = $content -replace 'src="[^"]*src/img/LogoNero.png"', 'src="' + (Resolve-Path -Path '..' -Relative) + '/assets/images/LogoNero.png"'
    Set-Content -Path $navFile -Value $newContent -NoNewline
    Write-Host "Aggiornato: $navFile" -ForegroundColor Green
}

# Aggiorna menu.js
$menuJs = "assets\js\menu.js"
if (Test-Path $menuJs) {
    $content = Get-Content -Path $menuJs -Raw
    $newContent = $content -replace "'/src/img/", "'/assets/images/"
    Set-Content -Path $menuJs -Value $newContent -NoNewline
    Write-Host "Aggiornato: $menuJs" -ForegroundColor Green
}

# Aggiorna items.js
$itemsJs = "assets\js\items.js"
if (Test-Path $itemsJs) {
    $content = Get-Content -Path $itemsJs -Raw
    $newContent = $content -replace '"/src/img/Adventures/', '"/assets/images/Adventures/'
    Set-Content -Path $itemsJs -Value $newContent -NoNewline
    Write-Host "Aggiornato: $itemsJs" -ForegroundColor Green
}

# Aggiorna il file README
$readmeFile = "src\img\README-MENU-IMAGES.txt"
if (Test-Path $readmeFile) {
    $content = Get-Content -Path $readmeFile -Raw
    $newContent = $content -replace '/src/img/', '/assets/images/'
    
    # Crea la directory di destinazione se non esiste
    $destDir = "assets\images"
    if (-not (Test-Path $destDir)) {
        New-Item -ItemType Directory -Path $destDir -Force | Out-Null
    }
    
    # Sposta il file README nella nuova posizione
    $newReadmePath = Join-Path $destDir "README-MENU-IMAGES.txt"
    Set-Content -Path $newReadmePath -Value $newContent -NoNewline
    
    # Se il file esisteva nella vecchia posizione, lo elimina
    if (Test-Path $readmeFile) {
        Remove-Item -Path $readmeFile -Force
    }
    
    Write-Host "Spostato e aggiornato: $readmeFile -> $newReadmePath" -ForegroundColor Green
}

# Sposta la cartella delle immagini delle avventure se esiste
$oldAdventuresDir = "src\img\Adventures"
$newAdventuresDir = "assets\images\Adventures"

if (Test-Path $oldAdventuresDir) {
    if (-not (Test-Path $newAdventuresDir)) {
        New-Item -ItemType Directory -Path $newAdventuresDir -Force | Out-Null
    }
    
    Get-ChildItem -Path $oldAdventuresDir | ForEach-Object {
        $destPath = Join-Path $newAdventuresDir $_.Name
        Move-Item -Path $_.FullName -Destination $destPath -Force
        Write-Host "Spostato: $($_.FullName) -> $destPath"
    }
    
    # Rimuovi la cartella vuota
    if ((Get-ChildItem -Path $oldAdventuresDir -ErrorAction SilentlyContinue | Measure-Object).Count -eq 0) {
        Remove-Item -Path $oldAdventuresDir -Force -Recurse
    }
}

Write-Host "`nAggiornamento dei percorsi completato!" -ForegroundColor Green
