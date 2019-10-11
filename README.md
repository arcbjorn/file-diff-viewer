# File Diff Viewer

Beautiful side-by-side and unified diff viewer with syntax highlighting and inline changes.

## Features

- Side-by-side and unified diff views
- Syntax highlighting for 100+ languages
- Inline character-level changes
- Collapse unchanged sections
- Search within diffs
- Export to HTML/PDF
- Git integration
- Word-level diff mode

## Usage

```php
// Compare files
$diff = Diff::compare('file1.php', 'file2.php');

// Side-by-side view
echo $diff->sideBySide()->render();

// Unified view
echo $diff->unified()->render();

// Character-level diff
echo $diff->inline()->render();

// Git commit diff
$diff = Diff::fromGit('HEAD~1', 'HEAD');
```

## CLI

```bash
# Compare files
php diff file1.txt file2.txt --side-by-side

# Git diff
php diff --git HEAD~1..HEAD --format=html > diff.html

# Directory diff
php diff dir1/ dir2/ --recursive
```

## Features

- GitHub-style diff UI
- Collapsible sections
- Jump to next/prev change
- Copy diff to clipboard
- Permalink to specific lines

## Requirements

- PHP 7.2+
