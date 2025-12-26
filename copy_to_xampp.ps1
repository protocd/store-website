# Скрипт для копирования проекта в XAMPP htdocs

$source = "C:\Users\kauiw\store_website"
$destination = "C:\xampp\htdocs\store_website"

Write-Host "Копирование файлов проекта в XAMPP..." -ForegroundColor Green
Write-Host "Источник: $source" -ForegroundColor Yellow
Write-Host "Назначение: $destination" -ForegroundColor Yellow

# Создаем директорию назначения, если её нет
if (-not (Test-Path $destination)) {
    New-Item -ItemType Directory -Path $destination -Force | Out-Null
    Write-Host "Создана директория: $destination" -ForegroundColor Green
}

# Копируем все файлы и папки, исключая .git и другие служебные
$exclude = @('.git', '.gitignore', '__pycache__', '*.pyc', '.idea')
Get-ChildItem -Path $source -Recurse | Where-Object {
    $shouldExclude = $false
    foreach ($pattern in $exclude) {
        if ($_.FullName -like "*$pattern*") {
            $shouldExclude = $true
            break
        }
    }
    -not $shouldExclude
} | ForEach-Object {
    $relativePath = $_.FullName.Substring($source.Length + 1)
    $destPath = Join-Path $destination $relativePath
    
    if ($_.PSIsContainer) {
        if (-not (Test-Path $destPath)) {
            New-Item -ItemType Directory -Path $destPath -Force | Out-Null
        }
    } else {
        $destDir = Split-Path $destPath -Parent
        if (-not (Test-Path $destDir)) {
            New-Item -ItemType Directory -Path $destDir -Force | Out-Null
        }
        Copy-Item -Path $_.FullName -Destination $destPath -Force
        Write-Host "Скопировано: $relativePath" -ForegroundColor Cyan
    }
}

Write-Host "`nКопирование завершено!" -ForegroundColor Green
Write-Host "Теперь откройте в браузере: http://localhost:8080/store_website/" -ForegroundColor Yellow
