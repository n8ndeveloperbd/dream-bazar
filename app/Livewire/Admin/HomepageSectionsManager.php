<?php

namespace App\Livewire\Admin;

use App\Models\AuditLog;
use App\Models\HomepageSection;
use App\Services\HomepageSectionService;
use Livewire\Component;

class HomepageSectionsManager extends Component
{
    public ?int $editingId = null;
    public string $titleBn = '';
    public string $titleEn = '';
    public string $subtitleBn = '';
    public string $subtitleEn = '';
    public string $badgeBn = '';
    public string $badgeEn = '';
    public string $viewAllUrl = '';

    public function mount(): void
    {
        HomepageSectionService::seedDefaultsIfEmpty();
    }

    public function editSection(int $id): void
    {
        abort_unless(auth()->user()?->hasPermission('settings.manage'), 403);
        $s = HomepageSection::findOrFail($id);
        $this->editingId = $s->id;
        $this->titleBn = $s->title_bn;
        $this->titleEn = $s->title_en;
        $this->subtitleBn = (string) ($s->subtitle_bn ?? '');
        $this->subtitleEn = (string) ($s->subtitle_en ?? '');
        $this->badgeBn = (string) ($s->badge_bn ?? '');
        $this->badgeEn = (string) ($s->badge_en ?? '');
        $this->viewAllUrl = (string) ($s->view_all_url ?? '');
    }

    public function saveSection(): void
    {
        abort_unless(auth()->user()?->hasPermission('settings.manage'), 403);
        if (! $this->editingId) {
            return;
        }
        $this->validate([
            'titleBn' => ['required', 'string', 'max:200'],
            'titleEn' => ['required', 'string', 'max:200'],
        ]);

        $section = HomepageSection::findOrFail($this->editingId);
        $section->update([
            'title_bn' => $this->titleBn,
            'title_en' => $this->titleEn,
            'subtitle_bn' => $this->subtitleBn ?: null,
            'subtitle_en' => $this->subtitleEn ?: null,
            'badge_bn' => $this->badgeBn ?: null,
            'badge_en' => $this->badgeEn ?: null,
            'view_all_url' => $this->viewAllUrl ?: null,
        ]);

        HomepageSectionService::clearCache();
        AuditLog::record('homepage_section.updated', $section);
        $this->editingId = null;
        session()->flash('msg', 'Homepage section updated live!');
    }

    public function toggleActive(int $id): void
    {
        abort_unless(auth()->user()?->hasPermission('settings.manage'), 403);
        $section = HomepageSection::findOrFail($id);
        $section->update(['is_active' => ! $section->is_active]);
        HomepageSectionService::clearCache();
        AuditLog::record('homepage_section.toggled', $section);
    }

    public function moveUp(int $id): void
    {
        $this->move($id, -1);
    }

    public function moveDown(int $id): void
    {
        $this->move($id, 1);
    }

    protected function move(int $id, int $dir): void
    {
        abort_unless(auth()->user()?->hasPermission('settings.manage'), 403);
        $sections = HomepageSection::orderBy('sort_order')->orderBy('id')->get()->values();
        $index = $sections->search(fn (HomepageSection $s) => $s->id === $id);
        if ($index === false) {
            return;
        }

        $targetIndex = $index + $dir;
        if ($targetIndex < 0 || $targetIndex >= $sections->count()) {
            return;
        }

        $current = $sections[$index];
        $swap = $sections[$targetIndex];

        $tmpOrder = $current->sort_order;
        $current->update(['sort_order' => $swap->sort_order === $tmpOrder ? $targetIndex + 1 : $swap->sort_order]);
        $swap->update(['sort_order' => $tmpOrder === $swap->sort_order ? $index + 1 : $tmpOrder]);

        HomepageSectionService::clearCache();
        session()->flash('msg', 'Section order updated.');
    }

    public function render()
    {
        return view('livewire.admin.homepage-sections-manager', [
            'sections' => HomepageSectionService::visible(true),
        ]);
    }
}
