<?php

namespace App\DataTables;

use App\Models\User;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;
use Illuminate\Http\Request;

class UsersDataTable extends DataTable
{
    /**
     * Build DataTable class.
     *
     * @param mixed $query Results from query() method.
     * @return \Yajra\DataTables\DataTableAbstract
     */
    public function dataTable($query)
    {
           
        if ($this->request()->user()->type == 'super_admin') {
            $type = ['user', 'admin'];
        }

        $query->whereIn("type", $type);


        return datatables()
            ->eloquent($query)
            ->filter(function ($query) {
                if (request()->has('recherche')) {
                    $query->where('name', 'LIKE', '%' . request('recherche') . '%')
                    ->orWhere('city', 'LIKE', '%' . request('recherche') . '%')
                    ->orWhere('email', 'LIKE', '%' . request('recherche') . '%')
                    ->orWhere('status', 'LIKE', '%' . request('recherche') . '%')
                    ->orWhere('firstname', 'LIKE', '%' . request('recherche') . '%');
                }
            })
            ->setRowClass('tx-12')
            ->editColumn('created_at', function ($row) {
                return date_format($row->created_at, "Y-m-d h:m");           
                
            })
            ->editColumn('actions', function(User $user) {
                
                $deleteUser = '<a href="#delete" data-action="'.route("deleteUser", ["id" => $user->id]).'" class="btn btn-xs btn-outline-danger delete-btn" data-toggle="tooltip" data-placement="top" title="Supprimer l\'utilisateur"><i data-feather="trash"></i></a>';
                
                return '<div class="actions-btn"><a href="'.route("cardUser", ["id" => $user->id]).'" class="btn btn-xs btn-outline-info" data-toggle="tooltip" data-placement="top" title="" data-original-title="Voir la fiche"><i data-feather="eye"></i>
                    </a>'.$deleteUser.'</div>';
            })
            ->editColumn('type', function ($row) {
                
                if($row->type == "admin"){
                    return "Administrateur";
                }

                return "Candidat";
                
            })
            ->rawColumns(["verified", "created_at", "actions"]);
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\User $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(User $model)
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
                    ->setTableId('users')
                    ->columns($this->getColumns())
                    ->parameters([
                        'searching' => false,
                    ])
                    ->ajax([
                        'url' => route('listUsers'),
                        'data' => 'function(d) {
                            
                            if(typeof $("#recherche").val() !== "undefined" && $("#recherche").val()){
                                d.recherche = $("#recherche").val();
                            }
                             
                        }'
                    ])
                    ->language("https://cdn.datatables.net/plug-ins/1.12.1/i18n/fr-FR.json")
                    ->dom('Bfrtip')
                    ->orderBy(1);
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
            Column::make('name')->title("Nom complet"),
            Column::make('email')->title("Email"),
            Column::make('city')->title("Ville"),
            Column::make('created_at')->title("Date d'inscription"),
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
        return 'Users_' . date('YmdHis');
    }


}
