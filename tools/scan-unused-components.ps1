$ErrorActionPreference = 'Stop'

$repoRoot = Join-Path $PSScriptRoot '..' | Resolve-Path
$repoRoot = $repoRoot.Path

$viewRoot = Join-Path $repoRoot 'resources\views'
$componentViewRoot = Join-Path $viewRoot 'components'
$componentClassRoot = Join-Path $repoRoot 'app\View\Components'

function To-ViewNameFromPath([string]$fullPath, [string]$root) {
  $rel = $fullPath.Substring($root.Length).TrimStart('\','/')
  $rel = $rel -replace '\\','.'
  return ($rel -replace '\.blade\.php$','')
}

function Get-ComponentKeyFromViewName([string]$viewName) {
  if ($viewName.StartsWith('components.')) {
    return $viewName.Substring('components.'.Length)
  }
  return $viewName
}

$componentViews = @{}
if (Test-Path -LiteralPath $componentViewRoot) {
  $componentBladeFiles = Get-ChildItem -Path $componentViewRoot -Recurse -Filter '*.blade.php' -File
  foreach ($f in $componentBladeFiles) {
    $viewName = 'components.' + (To-ViewNameFromPath $f.FullName $componentViewRoot)
    $key = Get-ComponentKeyFromViewName $viewName
    $componentViews[$key] = [pscustomobject]@{ key = $key; viewName = $viewName; viewPath = $f.FullName }
  }
}

# Map: components.xxx => list of PHP component classes that render it
$viewToClasses = @{}
if (Test-Path -LiteralPath $componentClassRoot) {
  $componentClassFiles = Get-ChildItem -Path $componentClassRoot -Recurse -Filter '*.php' -File
  $rxView = [regex]::new("view\(\s*[\x27\x22](?<name>components\.[^\x27\x22]+)[\x27\x22]\s*\)")

  foreach ($cf in $componentClassFiles) {
    try {
      $content = Get-Content -Raw -LiteralPath $cf.FullName
    } catch {
      continue
    }
    if ($null -eq $content) { continue }

    $m = $rxView.Match($content)
    if (-not $m.Success) { continue }

    $vn = $m.Groups['name'].Value.Trim()
    if ([string]::IsNullOrWhiteSpace($vn)) { continue }

    if (-not $viewToClasses.ContainsKey($vn)) {
      $viewToClasses[$vn] = New-Object System.Collections.Generic.List[string]
    }
    $viewToClasses[$vn].Add($cf.FullName)
  }
}

$bladeFiles = Get-ChildItem -Path $viewRoot -Recurse -Filter '*.blade.php' -File
$sourceFiles = @()
$sourceFiles += Get-ChildItem -Path (Join-Path $repoRoot 'routes') -Recurse -Include '*.php' -File -ErrorAction SilentlyContinue
$sourceFiles += Get-ChildItem -Path (Join-Path $repoRoot 'app') -Recurse -Include '*.php' -File -ErrorAction SilentlyContinue
$sourceFiles += $bladeFiles

# Exclude component class files from "usage" scanning: they reference their own view by design.
$componentClassFilesForExclusion = @()
if (Test-Path -LiteralPath $componentClassRoot) {
  $componentClassFilesForExclusion = Get-ChildItem -Path $componentClassRoot -Recurse -Filter '*.php' -File
}
$componentClassPathSet = New-Object System.Collections.Generic.HashSet[string]
foreach ($cf in $componentClassFilesForExclusion) {
  $null = $componentClassPathSet.Add($cf.FullName)
}

$usedComponentKeys = New-Object System.Collections.Generic.HashSet[string]
$usedComponentViews = New-Object System.Collections.Generic.HashSet[string]

$rxTag = [regex]::new('<\s*\/??\s*x-(?<name>[A-Za-z0-9\-\.:]+)')
$viewRefPatterns = @(
  'view\(\s*[\x27\x22](?<name>[^\x27\x22]+)[\x27\x22]',
  'loadView\(\s*[\x27\x22](?<name>[^\x27\x22]+)[\x27\x22]',
  '@extends\(\s*[\x27\x22](?<name>[^\x27\x22]+)[\x27\x22]',
  '@include(?:If|When|First)?\(\s*[\x27\x22](?<name>[^\x27\x22]+)[\x27\x22]',
  '@component\(\s*[\x27\x22](?<name>[^\x27\x22]+)[\x27\x22]'
)

foreach ($sf in $sourceFiles) {
  try {
    $content = Get-Content -Raw -LiteralPath $sf.FullName
  } catch {
    continue
  }
  if ($null -eq $content) { continue }

  foreach ($m in $rxTag.Matches($content)) {
    $name = $m.Groups['name'].Value
    if ([string]::IsNullOrWhiteSpace($name)) { continue }
    $name = $name.Trim()
    $null = $usedComponentKeys.Add($name)
  }

  if (-not $componentClassPathSet.Contains($sf.FullName)) {
    foreach ($pat in $viewRefPatterns) {
      $rx = [regex]::new($pat)
      foreach ($m in $rx.Matches($content)) {
        $vn = $m.Groups['name'].Value
        if ([string]::IsNullOrWhiteSpace($vn)) { continue }
        $vn = $vn.Trim()
        if ($vn.StartsWith('components.')) {
          $null = $usedComponentViews.Add($vn)
        }
      }
    }
  }
}

# Consider dot and kebab forms equivalent: record a normalized set we can check against
$usedNormalized = New-Object System.Collections.Generic.HashSet[string]
foreach ($k in $usedComponentKeys) {
  $null = $usedNormalized.Add($k)
  $null = $usedNormalized.Add(($k -replace '\.', '-'))
  $null = $usedNormalized.Add(($k -replace '-', '.'))
}

$unused = @()
foreach ($entry in $componentViews.Values) {
  $key = $entry.key
  $tagDot = $key
  $tagKebab = ($key -replace '\.', '-')
  $viewName = $entry.viewName

  $isUsed = $false
  if ($usedNormalized.Contains($tagDot) -or $usedNormalized.Contains($tagKebab)) { $isUsed = $true }
  if ($usedComponentViews.Contains($viewName)) { $isUsed = $true }

  if (-not $isUsed) {
    $classes = @()
    if ($viewToClasses.ContainsKey($viewName)) {
      $classes = $viewToClasses[$viewName]
    }

    $unused += [pscustomobject]@{
      key = $key
      view = $viewName
      viewPath = $entry.viewPath
      classPaths = ($classes -join '; ')
    }
  }
}

$unused = $unused | Sort-Object key

$reportPath = Join-Path $repoRoot 'unused-components-report.txt'
$unused | ForEach-Object { "$($_.key) => $($_.viewPath) | class: $($_.classPaths)" } | Set-Content -Encoding UTF8 -Path $reportPath

Write-Host "TOTAL_COMPONENT_VIEWS=$($componentViews.Count)"
Write-Host "USED_TAGS=$($usedComponentKeys.Count)"
Write-Host "USED_COMPONENT_VIEW_STRINGS=$($usedComponentViews.Count)"
Write-Host "UNUSED_COMPONENTS=$($unused.Count)"
Write-Host "Report written: $reportPath"

if ($unused.Count -le 50) {
  $unused | Format-Table -AutoSize
} else {
  $unused | Select-Object -First 50 | Format-Table -AutoSize
  Write-Host "... (see report file for full list)"
}
