<?php

namespace App\DataTables;

use App\Models\Offer;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;
use Auth;

class OffersDataTable extends DataTable
{
    /**
     * Build DataTable class.
     *
     * @param mixed $query Results from query() method.
     * @return \Yajra\DataTables\DataTableAbstract
     */
    public function dataTable($query)
    {

        $isAdmin = in_array(Auth::user()->type, ["super_admin", "admin"]);
        $userId =  Auth::user()->id;

        $query->with('category:id,name')->orderBy('created_at', 'DESC');

        if(!$isAdmin && $userId){
            $query->whereHas("brand", function($query) use($userId){
                return $query->where('owner_id', $userId);
            });
        }

        return datatables()
            ->eloquent($query)
            ->setRowClass('tx-12')
            ->editColumn('caption', function ($row) {
                return $row->caption;
            })
            ->editColumn('content', function ($row) {
                return $row->content;
            })
            ->editColumn('category', function ($row) {
                return $row->category->name;
            })
            ->editColumn('created_at', function ($row) {
                return date_format($row->created_at, "Y-m-d h:m");           
                
            })
            ->editColumn('actions', function(Offer $offer) {
                $user = Auth::user();
                $validation = '';
                if($offer->published){
                    if(in_array($user->type, ['super_admin'])){
                        $validation = '<div class="actions-btn"><a href="#" data-action="'.route("validateOffer", ["id" => $offer->id]).'" class="btn btn-xs btn-outline-danger validate-btn" data-toggle="tooltip" data-placement="top" title="" data-original-title="Désapprouver"><i data-feather="x"></i></a>';
                    }
                    return $validation.'<a href="'.route("editOffer", ["id" => $offer->id]).'" class="btn btn-xs btn-outline-info" data-toggle="tooltip" data-placement="top" title="" data-original-title="Modifier l\'offre"><i data-feather="edit"></i>
            </a><a href="#delete" data-action="'.route("deleteOffer", ["id" => $offer->id]).'" class="btn btn-xs btn-outline-danger delete-btn" data-toggle="tooltip" data-placement="top" title="Supprimer"><i data-feather="trash"></i></a></div>';
                }
                if(in_array($user->type, ['super_admin'])){
                    $validation = '<div class="actions-btn"><a href="#" data-action="'.route("validateOffer", ["id" => $offer->id]).'" class="btn btn-xs btn-outline-success validate-btn" data-toggle="tooltip" data-placement="top" title="" data-original-title="Approuver"><i data-feather="check"></i></a>';
                }
                return $validation.'<a href="'.route("editOffer", ["id" => $offer->id]).'" class="btn btn-xs btn-outline-info" data-toggle="tooltip" data-placement="top" title="" data-original-title="Modifier l\'offre"><i data-feather="edit"></i>
            </a><a href="#delete" data-action="'.route("deleteOffer", ["id" => $offer->id]).'" class="btn btn-xs btn-outline-danger delete-btn" data-toggle="tooltip" data-placement="top" title="Supprimer"><i data-feather="trash"></i></a></div>';
            })
            ->editColumn('published', function ($row) {
                return $row->published ? 'Oui' : 
                                       'Non';           
                
            })
           
            ->rawColumns(["published", "created_at", "actions", "category_id"]);
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\Offer $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(Offer $model)
    {
        return $model->newQuery();
    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html()
    {
        return $this->builder()
                    ->setTableId('offers')
                    ->columns($this->getColumns())
                    ->minifiedAjax()
                    ->dom('Bfrtip')
                    ->orderBy(1)
                    ->language("https://cdn.datatables.net/plug-ins/1.12.1/i18n/fr-FR.json");
    }

    /**
     * Get columns.
     *
     * @return array
     */
    protected function getColumns()
    {
        return [
            Column::make('id'),
            Column::make('caption')->title("Titre de l'offre"),
            Column::make('content')->title("Description"),
            Column::make('category')->title("Catégorie")->name("category.name"),
            Column::make('published')->title("Publié"),
            Column::make('created_at')->title("Date de création"),
            Column::make('actions')->title("Actions")->searchable(false),
        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename()
    {
        return 'Offers_' . date('YmdHis');
    }
}
