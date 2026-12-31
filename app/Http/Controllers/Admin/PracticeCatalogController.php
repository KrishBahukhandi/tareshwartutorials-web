<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SavePracticeCatalogEntryRequest;
use App\Support\PracticeCatalogAdmin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class PracticeCatalogController extends Controller
{
    public function index(PracticeCatalogAdmin $catalog): View
    {
        URL::useAssetOrigin('https://'.config('practice.admin_host'));

        return view('admin.practice.catalog', $catalog->page());
    }

    public function save(SavePracticeCatalogEntryRequest $request, PracticeCatalogAdmin $catalog): RedirectResponse
    {
        $entry = $request->route('entry');
        $catalog->save($request->validated(), $entry === null ? null : (int) $entry);

        return $this->backToList($catalog, $entry === null ? 'Entry added.' : 'Changes saved.');
    }

    public function destroy(Request $request, PracticeCatalogAdmin $catalog): RedirectResponse
    {
        $catalog->delete((int) $request->route('entry'));

        return $this->backToList($catalog, 'Entry removed.');
    }

    private function backToList(PracticeCatalogAdmin $catalog, string $status): RedirectResponse
    {
        return redirect()->away(route("practice-admin.catalog.{$catalog->level}", $catalog->parameters()))
            ->with('catalog_status', $status);
    }
}
