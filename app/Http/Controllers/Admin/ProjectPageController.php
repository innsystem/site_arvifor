<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateProjectPageRequest;
use App\Models\ProjectsPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProjectPageController extends Controller
{
    public function edit(): View
    {
        return view('admin.projects.edit', [
            'page' => ProjectsPage::query()->first() ?? new ProjectsPage(ProjectsPage::defaults()),
        ]);
    }

    public function update(UpdateProjectPageRequest $request): RedirectResponse
    {
        $page = ProjectsPage::query()->first() ?? new ProjectsPage;
        $page->fill($request->validated())->save();

        return redirect()
            ->route('admin.projects.edit')
            ->with('success', 'Página de projetos atualizada.');
    }
}
