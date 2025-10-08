<?php

namespace App\DataTables;

use App\Models\Candidate;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;
use Illuminate\Http\Request;
use Auth;

class CandidateDataTable extends DataTable
{
    /**
     * Build DataTable class.
     *
     * @param mixed $query Results from query() method.
     * @return \Yajra\DataTables\DataTableAbstract
     */
    public function dataTable($query)
    {

        return datatables()
            ->eloquent($query)
            ->setRowClass('tx-12')
            ->editColumn('created_at', function ($row) {
                return date_format($row->created_at, "Y-m-d h:m");           
                
            })
            ->editColumn('actions', function(Candidate $candidate) {
                if(Auth::user()->type == "super_admin") {
                    
                $edit = '<div class="actions-btn"><a href="'.route("editCandidate", ["id" => $candidate->id]).'" class="btn btn-xs btn-outline-info" data-toggle="tooltip" data-placement="top" title="" data-original-title="Modifié candidat
                "><i data-feather="edit"></i></a></div>';
                    return $edit;
                }
            })
            ->rawColumns(["created_at", "actions"]);
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\Candidate $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(Candidate $model)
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
                    ->setTableId('candidates')
                    ->columns($this->getColumns())
                    ->language("https://cdn.datatables.net/plug-ins/1.12.1/i18n/fr-FR.json")
                    ->dom('Bfrtip');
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
            Column::make('firstname')->title("Prénom"),
            Column::make('lastname')->title("Nom"),
            Column::make('email')->title("Email"),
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
        return 'candidate_' . date('YmdHis');
    }


}
