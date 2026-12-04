<?php

namespace App\Http\Controllers;

use App\Models\TicketCategory;
use App\Models\Tickets;
use App\Models\TicketSubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

// Master menu kategori & sub kategori tiket (khusus admin)
class TicketCategoryController extends Controller
{
    public function index()
    {
        $categories = TicketCategory::ordered()->with('subCategories')->get();

        // Jumlah tiket per kategori / sub kategori (tiket menyimpan nama sebagai teks)
        $categoryCounts = Tickets::selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $subCounts = Tickets::selectRaw('category, sub_category, COUNT(*) as total')
            ->groupBy('category', 'sub_category')
            ->get()
            ->mapWithKeys(fn ($row) => [$row->category . '||' . $row->sub_category => $row->total]);

        return view('pages.ticketcategories', compact('categories', 'categoryCounts', 'subCounts'));
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate($this->categoryRules());

        $data['sort_order'] = filled($data['sort_order'] ?? null) ? $data['sort_order'] : (int) TicketCategory::max('sort_order') + 1;
        $category = TicketCategory::create($data + ['is_active' => true]);

        $this->log('CATEGORY_CREATED', ['category_id' => $category->id, 'name' => $category->name]);

        return back()->with('success', "Kategori \"{$category->name}\" ditambahkan.");
    }

    public function updateCategory(Request $request, TicketCategory $category)
    {
        $data = $request->validate($this->categoryRules($category));
        $data['is_active']    = $request->boolean('is_active');
        $data['sort_order'] = filled($data['sort_order'] ?? null) ? $data['sort_order'] : $category->sort_order;
        $oldName = $category->name;

        DB::transaction(function () use ($category, $data, $oldName) {
            $category->update($data);

            // Ganti nama → tiket yang memakai nama lama ikut diperbarui
            if ($oldName !== $category->name) {
                Tickets::where('category', $oldName)->update(['category' => $category->name]);
            }
        });

        $this->log('CATEGORY_UPDATED', ['category_id' => $category->id, 'old_name' => $oldName, 'name' => $category->name]);

        return back()->with('success', "Kategori \"{$category->name}\" diperbarui.");
    }

    public function destroyCategory(TicketCategory $category)
    {
        $used = Tickets::where('category', $category->name)->count();
        if ($used > 0) {
            return back()->with('error', "Kategori \"{$category->name}\" dipakai {$used} tiket. Nonaktifkan saja agar riwayat tetap utuh.");
        }

        $category->delete();
        $this->log('CATEGORY_DELETED', ['category_id' => $category->id, 'name' => $category->name]);

        return back()->with('success', "Kategori \"{$category->name}\" dihapus.");
    }

    public function storeSubCategory(Request $request, TicketCategory $category)
    {
        $data = $request->validate($this->subCategoryRules($category));

        $data['sort_order'] = filled($data['sort_order'] ?? null) ? $data['sort_order'] : (int) $category->subCategories()->max('sort_order') + 1;
        $sub = $category->subCategories()->create($data + ['is_active' => true]);

        $this->log('SUB_CATEGORY_CREATED', ['sub_category_id' => $sub->id, 'category' => $category->name, 'name' => $sub->name]);

        return back()->with('success', "Sub kategori \"{$sub->name}\" ditambahkan.");
    }

    public function updateSubCategory(Request $request, TicketSubCategory $subCategory)
    {
        $category = $subCategory->category;
        $data = $request->validate($this->subCategoryRules($category, $subCategory));
        $data['is_active']    = $request->boolean('is_active');
        $data['sort_order'] = filled($data['sort_order'] ?? null) ? $data['sort_order'] : $subCategory->sort_order;
        $oldName = $subCategory->name;

        DB::transaction(function () use ($subCategory, $category, $data, $oldName) {
            $subCategory->update($data);

            if ($oldName !== $subCategory->name) {
                Tickets::where('category', $category->name)
                    ->where('sub_category', $oldName)
                    ->update(['sub_category' => $subCategory->name]);
            }
        });

        $this->log('SUB_CATEGORY_UPDATED', ['sub_category_id' => $subCategory->id, 'old_name' => $oldName, 'name' => $subCategory->name]);

        return back()->with('success', "Sub kategori \"{$subCategory->name}\" diperbarui.");
    }

    public function destroySubCategory(TicketSubCategory $subCategory)
    {
        $used = $subCategory->ticketCount();
        if ($used > 0) {
            return back()->with('error', "Sub kategori \"{$subCategory->name}\" dipakai {$used} tiket. Nonaktifkan saja agar riwayat tetap utuh.");
        }

        $subCategory->delete();
        $this->log('SUB_CATEGORY_DELETED', ['sub_category_id' => $subCategory->id, 'name' => $subCategory->name]);

        return back()->with('success', "Sub kategori \"{$subCategory->name}\" dihapus.");
    }

    private function categoryRules(?TicketCategory $category = null): array
    {
        return [
            'name'        => ['required', 'string', 'max:100', Rule::unique('ticket_categories', 'name')->ignore($category?->id)],
            'description' => ['nullable', 'string', 'max:255'],
            'sort_order'  => ['nullable', 'integer', 'min:0', 'max:9999'],
        ];
    }

    private function subCategoryRules(TicketCategory $category, ?TicketSubCategory $sub = null): array
    {
        return [
            'name' => [
                'required', 'string', 'max:100',
                Rule::unique('ticket_sub_categories', 'name')
                    ->where('ticket_category_id', $category->id)
                    ->ignore($sub?->id),
            ],
            'description' => ['nullable', 'string', 'max:255'],
            'sort_order'  => ['nullable', 'integer', 'min:0', 'max:9999'],
        ];
    }

    private function log(string $event, array $context): void
    {
        Log::info("TICKET_{$event}", $context + ['user_id' => Auth::id()]);
    }
}
