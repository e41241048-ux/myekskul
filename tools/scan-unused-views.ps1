$ErrorActionPreference = 'Stop'

$viewRoot = Join-Path $PSScriptRoot '..\resources\views' | Resolve-Path
$viewRoot = $viewRoot.Path

function To-ViewName([string]$fullPath) {
  $rel = $fullPath.Substring($viewRoot.Length).TrimStart('\','/')
  $rel = $rel -replace '\\','.'
  return ($rel -replace '\.blade\.php$','')
}

$bladeFiles = Get-ChildItem -Path $viewRoot -Recurse -Filter '*.blade.php' -File

$allViews = @{}
foreach ($f in $bladeFiles) {
  $allViews[(To-ViewName $f.FullName)] = $f.FullName
}

$sourceFiles = @()
$sourceFiles += Get-ChildItem -Path (Join-Path $PSScriptRoot '..\routes') -Recurse -Include '*.php' -File -ErrorAction SilentlyContinue
$sourceFiles += Get-ChildItem -Path (Join-Path $PSScriptRoot '..\app') -Recurse -Include '*.php' -File -ErrorAction SilentlyContinue
$sourceFiles += $bladeFiles

$patterns = @(
  'view\(\s*[\x27\x22](?<name>[^\x27\x22]+)[\x27\x22]',
  'loadView\(\s*[\x27\x22](?<name>[^\x27\x22]+)[\x27\x22]',
  '@extends\(\s*[\x27\x22](?<name>[^\x27\x22]+)[\x27\x22]',
  '@include(?:If|When|First)?\(\s*[\x27\x22](?<name>[^\x27\x22]+)[\x27\x22]',
  '@component\(\s*[\x27\x22](?<name>[^\x27\x22]+)[\x27\x22]'
)

$used = New-Object System.Collections.Generic.HashSet[string]

foreach ($sf in $sourceFiles) {
  try {
    $content = Get-Content -Raw -LiteralPath $sf.FullName
  } catch {
    continue
  }

  if ($null -eq $content) {
    continue
  }

  foreach ($pat in $patterns) {
    $rx = [regex]::new($pat)
    foreach ($m in $rx.Matches($content)) {
      $name = $m.Groups['name'].Value
      if ([string]::IsNullOrWhiteSpace($name)) { continue }
      $name = $name.Trim()
      $null = $used.Add($name)
    }
  }
}

$excludePrefixes = @('components.','layouts.','errors.','vendor.','admin.partials.')
$unused = @()

foreach ($kv in $allViews.GetEnumerator()) {
  $view = $kv.Key
  $path = $kv.Value

  $excluded = $false
  foreach ($p in $excludePrefixes) {
    if ($view.StartsWith($p)) { $excluded = $true; break }
  }
  if ($excluded) { continue }

  if (-not $used.Contains($view)) {
    $unused += [pscustomobject]@{ view = $view; path = $path }
  }
}

$unused = $unused | Sort-Object view

$reportPath = Join-Path $PSScriptRoot '..\unused-views-report.txt' | Resolve-Path -ErrorAction SilentlyContinue
if (-not $reportPath) {
  $reportPath = (Join-Path $PSScriptRoot '..\unused-views-report.txt')
} else {
  $reportPath = $reportPath.Path
}

$unused | ForEach-Object { "$($_.view) => $($_.path)" } | Set-Content -Encoding UTF8 -Path $reportPath

Write-Host "TOTAL_VIEWS=$($allViews.Count)"
Write-Host "USED_REFERENCES=$($used.Count)"
Write-Host "UNUSED_CANDIDATES=$($unused.Count)"
Write-Host "Report written: $reportPath"

if ($unused.Count -le 50) {
  $unused | Format-Table -AutoSize
} else {
  $unused | Select-Object -First 50 | Format-Table -AutoSize
  Write-Host "... (see report file for full list)"
}
