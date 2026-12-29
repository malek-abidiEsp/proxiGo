<?php
namespace App\Controllers\Back;

use App\Core\Controller;
use App\Models\Stats;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->requireAdmin();
    }

    public function index(): void
    {
        $s = new Stats();
        $this->render('back/dashboard/index', [
            't' => $s->totals(),
            'byCategory' => $s->byCategory(),
            'top' => $s->topMerchants(5),
            'low' => $s->lowStock(Stats::LOW_STOCK, 10),
            'threshold' => Stats::LOW_STOCK,
            'active' => 'dashboard',
        ], 'back');
    }
}
