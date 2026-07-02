<?php

namespace App\Livewire;

use App\Models\category;
use App\Models\Book;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Str;

class CategoryManager extends Component
{
    use AuthorizesRequests, WithPagination;

    // Form fields
    public string $name = '';
    public string $description = '';

    // State flags
    public bool $showModal = false;
    public bool $isEditing = false;
    public ?string $editingId = null;

    // Search & sort
    public string $search = '';
    public string $sortBy = 'name';

    // Delete confirm
    public bool $showDeleteConfirm = false;
    public ?string $deletingId = null;

    // Flash message
    public string $flashMessage = '';

    protected $queryString = ['search'];

    protected function rules(): array
    {
        return [
            'name'        => 'required|min:2|max:15',
            'description' => 'nullable|max:500',
        ];
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        $this->authorize('create categories');

        $this->reset(['name', 'description', 'editingId', 'isEditing']);
        $this->resetValidation();
        $this->showModal = true;
    }

    public function openEditModal(string $id): void
    {
        $this->authorize('edit categories');

        $cat = category::findOrFail($id);
        $this->editingId   = $cat->id;
        $this->name        = $cat->name;
        $this->description = $cat->description ?? '';
        $this->isEditing   = true;
        $this->resetValidation();
        $this->showModal   = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->reset(['name', 'description', 'editingId', 'isEditing']);
        $this->resetValidation();
    }

    public function save(): void
    {
        $this->authorize($this->isEditing ? 'edit categories' : 'create categories');

        $this->validate();

        if ($this->isEditing && $this->editingId) {
            $cat = category::findOrFail($this->editingId);
            $cat->update([
                'name'        => $this->name,
                'slug'        => Str::slug($this->name),
                'description' => $this->description,
            ]);
            $this->flashMessage = 'Category updated successfully!';
        } else {
            category::create([
                'name'        => $this->name,
                'slug'        => Str::slug($this->name),
                'description' => $this->description,
            ]);
            $this->flashMessage = 'Category created successfully!';
        }

        $this->closeModal();
    }

    public function confirmDelete(string $id): void
    {
        $this->authorize('delete categories');

        $this->deletingId        = $id;
        $this->showDeleteConfirm = true;
    }

    public function cancelDelete(): void
    {
        $this->showDeleteConfirm = false;
        $this->deletingId        = null;
    }

    public function deleteCategory(): void
    {
        $this->authorize('delete categories');

        if ($this->deletingId) {
            category::findOrFail($this->deletingId)->delete();
            $this->flashMessage = 'Category deleted successfully!';
        }
        $this->cancelDelete();
    }


    public function setSortBy(string $column): void
    {
        $this->sortBy = $column;
        $this->resetPage();
    }

    public function render()
    {
        $categories = category::query()
            ->withCount('books')
            ->when(
                $this->search,
                fn($q) => $q
                    ->where('name', 'like', "%{$this->search}%")
                    ->orWhere('description', 'like', "%{$this->search}%")
            )
            ->orderBy($this->sortBy)
            ->paginate(12);

        $totalCategories = category::count();
        $totalBooks      = Book::count();

        return view('livewire.category-manager', compact('categories', 'totalCategories', 'totalBooks'));
    }
}
