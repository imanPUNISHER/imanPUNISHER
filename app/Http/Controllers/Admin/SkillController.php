<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SkillController extends Controller
{
    public function index(): View
    {
        return view('admin.skills.index', [
            'skills' => Skill::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request, AuditLogger $audit): RedirectResponse
    {
        $skill = Skill::query()->create($this->validated($request));
        $audit->log('skill.saved', $skill, ['name' => $skill->name, 'level' => $skill->level]);

        return back()->with('status', __('ui.flash.skill_added'));
    }

    public function update(Request $request, Skill $skill, AuditLogger $audit): RedirectResponse
    {
        $skill->update($this->validated($request));
        $audit->log('skill.saved', $skill, ['name' => $skill->name, 'level' => $skill->level]);

        return back()->with('status', __('ui.flash.skill_saved'));
    }

    public function destroy(Skill $skill, AuditLogger $audit): RedirectResponse
    {
        $audit->log('skill.deleted', $skill, ['name' => $skill->name]);
        $skill->delete();

        return back()->with('status', __('ui.flash.skill_deleted'));
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:40'],
            'level' => ['required', 'integer', 'min:0', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        return [
            'name' => $data['name'],
            'level' => $data['level'],
            'sort_order' => $data['sort_order'] ?? 0,
            'is_visible' => $request->boolean('is_visible'),
        ];
    }
}
