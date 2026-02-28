<?php
namespace App\Controllers;

use App\Models\PieceModel;

class StockController extends BaseController
{

	public function index()

	{
		return view('stock/index');
	}
    public function alertes()
    {
        $model = new PieceModel();
        $data['pieces'] = $model->getPiecesSouseuil();

        return view('stock/alertes', $data);
    }
}
