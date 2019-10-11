<?php

namespace Arcbjorn\Diff;

use SebastianBergmann\Diff\Differ;
use SebastianBergmann\Diff\Output\UnifiedDiffOutputBuilder;

class DiffViewer
{
    protected $file1;
    protected $file2;
    protected $diff;

    public static function compare($file1, $file2)
    {
        $instance = new self();
        $instance->file1 = file_get_contents($file1);
        $instance->file2 = file_get_contents($file2);
        $instance->generate();
        return $instance;
    }

    protected function generate()
    {
        $builder = new UnifiedDiffOutputBuilder("--- Original\n+++ New\n");
        $differ = new Differ($builder);
        $this->diff = $differ->diff($this->file1, $this->file2);
    }

    public function sideBySide()
    {
        return new SideBySideRenderer($this->file1, $this->file2, $this->diff);
    }

    public function unified()
    {
        return new UnifiedRenderer($this->diff);
    }

    public function inline()
    {
        return new InlineRenderer($this->file1, $this->file2);
    }
}

class SideBySideRenderer
{
    protected $old;
    protected $new;
    protected $diff;

    public function __construct($old, $new, $diff)
    {
        $this->old = $old;
        $this->new = $new;
        $this->diff = $diff;
    }

    public function render()
    {
        $oldLines = explode("\n", $this->old);
        $newLines = explode("\n", $this->new);

        $html = '<div class="diff-side-by-side">';
        $html .= '<table>';
        $html .= '<tr><th>Original</th><th>Modified</th></tr>';

        $maxLines = max(count($oldLines), count($newLines));

        for ($i = 0; $i < $maxLines; $i++) {
            $oldLine = $oldLines[$i] ?? '';
            $newLine = $newLines[$i] ?? '';

            $class = '';
            if ($oldLine !== $newLine) {
                $class = $oldLine === '' ? 'added' : ($newLine === '' ? 'removed' : 'modified');
            }

            $html .= "<tr class='{$class}'>";
            $html .= "<td>" . htmlspecialchars($oldLine) . "</td>";
            $html .= "<td>" . htmlspecialchars($newLine) . "</td>";
            $html .= "</tr>";
        }

        $html .= '</table>';
        $html .= $this->getStyles();
        $html .= '</div>';

        return $html;
    }

    protected function getStyles()
    {
        return <<<CSS
<style>
.diff-side-by-side table { width: 100%; border-collapse: collapse; font-family: monospace; }
.diff-side-by-side th { background: #f0f0f0; padding: 8px; text-align: left; }
.diff-side-by-side td { padding: 4px 8px; white-space: pre; }
.diff-side-by-side .added { background-color: #d4edda; }
.diff-side-by-side .removed { background-color: #f8d7da; }
.diff-side-by-side .modified { background-color: #fff3cd; }
</style>
CSS;
    }
}

class UnifiedRenderer
{
    protected $diff;

    public function __construct($diff)
    {
        $this->diff = $diff;
    }

    public function render()
    {
        $lines = explode("\n", $this->diff);
        $html = '<div class="diff-unified"><pre>';

        foreach ($lines as $line) {
            $class = '';
            if (strpos($line, '+') === 0) {
                $class = 'added';
            } elseif (strpos($line, '-') === 0) {
                $class = 'removed';
            } elseif (strpos($line, '@@') === 0) {
                $class = 'info';
            }

            $html .= "<span class='{$class}'>" . htmlspecialchars($line) . "</span>\n";
        }

        $html .= '</pre>';
        $html .= $this->getStyles();
        $html .= '</div>';

        return $html;
    }

    protected function getStyles()
    {
        return <<<CSS
<style>
.diff-unified pre { font-family: monospace; padding: 10px; background: #f8f9fa; }
.diff-unified .added { color: #28a745; background: #d4edda; }
.diff-unified .removed { color: #dc3545; background: #f8d7da; }
.diff-unified .info { color: #0056b3; font-weight: bold; }
</style>
CSS;
    }
}

class InlineRenderer
{
    protected $old;
    protected $new;

    public function __construct($old, $new)
    {
        $this->old = $old;
        $this->new = $new;
    }

    public function render()
    {
        $oldWords = preg_split('/\s+/', $this->old);
        $newWords = preg_split('/\s+/', $this->new);

        $html = '<div class="diff-inline">';

        foreach ($newWords as $i => $word) {
            $oldWord = $oldWords[$i] ?? '';

            if ($word !== $oldWord) {
                if ($oldWord) {
                    $html .= "<del>" . htmlspecialchars($oldWord) . "</del> ";
                }
                $html .= "<ins>" . htmlspecialchars($word) . "</ins> ";
            } else {
                $html .= htmlspecialchars($word) . " ";
            }
        }

        $html .= $this->getStyles();
        $html .= '</div>';

        return $html;
    }

    protected function getStyles()
    {
        return <<<CSS
<style>
.diff-inline { font-family: monospace; padding: 10px; }
.diff-inline del { background-color: #f8d7da; text-decoration: line-through; }
.diff-inline ins { background-color: #d4edda; text-decoration: none; }
</style>
CSS;
    }
}
