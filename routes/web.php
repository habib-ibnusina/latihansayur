<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\User;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $salesToday = DB::table('transactions')
            ->whereDate('created_at', Carbon::today())
            ->count();

        $revenueThisMonth = DB::table('transactions')
            ->whereYear('created_at', Carbon::now()->year)
            ->whereMonth('created_at', Carbon::now()->month)
            ->sum('total_price');

        $budgetReportThisMonth = $revenueThisMonth;

        $recentSalesToday = DB::table('transaction_items')
            ->whereDate('created_at', Carbon::today())
            ->count();

        $websiteTrafficToday = 3420;

        $topSellingToday = DB::table('transaction_items')
            ->join('products', 'transaction_items.product_id', '=', 'products.id')
            ->select('products.name', DB::raw('SUM(transaction_items.quantity) as total_quantity'))
            ->whereDate('transaction_items.created_at', Carbon::today())
            ->groupBy('products.name')
            ->orderByDesc('total_quantity')
            ->first();

        $topSellingTodayName = $topSellingToday?->name ?? 'No data';
        $topSellingTodayQty = $topSellingToday?->total_quantity ?? 0;

        $customersThisYear = User::whereYear('created_at', Carbon::now()->year)->count();

        $reportsToday = DB::table('transaction_items')
            ->whereDate('created_at', Carbon::today())
            ->count();

        $newsUpdates = [
            'New product catalogue published',
            'Dashboard performance improved',
            'Scheduled system maintenance at 10 PM',
        ];

        return view('dashboard', compact(
            'salesToday',
            'revenueThisMonth',
            'budgetReportThisMonth',
            'recentSalesToday',
            'websiteTrafficToday',
            'topSellingTodayName',
            'topSellingTodayQty',
            'customersThisYear',
            'reportsToday',
            'newsUpdates'
        ));
    })->name('dashboard');

    Route::view('/components', 'pages.page', [
        'title' => 'Components',
        'subtitle' => 'Components',
        'message' => 'Halaman Components.'
    ])->name('components');

    // Components subpages
    Route::view('/components/alerts', 'pages.page', [
        'title' => 'Alerts', 'subtitle' => 'Components', 'message' => 'Halaman Alerts.'
    ])->name('components.alerts');
    Route::view('/components/accordion', 'pages.page', [
        'title' => 'Accordion', 'subtitle' => 'Components', 'message' => 'Halaman Accordion.'
    ])->name('components.accordion');
    Route::view('/components/badges', 'pages.page', [
        'title' => 'Badges', 'subtitle' => 'Components', 'message' => 'Halaman Badges.'
    ])->name('components.badges');
    Route::view('/components/breadcrumbs', 'pages.page', [
        'title' => 'Breadcrumbs', 'subtitle' => 'Components', 'message' => 'Halaman Breadcrumbs.'
    ])->name('components.breadcrumbs');
    Route::view('/components/buttons', 'pages.page', [
        'title' => 'Buttons', 'subtitle' => 'Components', 'message' => 'Halaman Buttons.'
    ])->name('components.buttons');
    Route::view('/components/cards', 'pages.page', [
        'title' => 'Cards', 'subtitle' => 'Components', 'message' => 'Halaman Cards.'
    ])->name('components.cards');
    Route::view('/components/carousel', 'pages.page', [
        'title' => 'Carousel', 'subtitle' => 'Components', 'message' => 'Halaman Carousel.'
    ])->name('components.carousel');
    Route::view('/components/list-group', 'pages.page', [
        'title' => 'List group', 'subtitle' => 'Components', 'message' => 'Halaman List group.'
    ])->name('components.listgroup');
    Route::view('/components/modal', 'pages.page', [
        'title' => 'Modal', 'subtitle' => 'Components', 'message' => 'Halaman Modal.'
    ])->name('components.modal');
    Route::view('/components/tabs', 'pages.page', [
        'title' => 'Tabs', 'subtitle' => 'Components', 'message' => 'Halaman Tabs.'
    ])->name('components.tabs');
    Route::view('/components/pagination', 'pages.page', [
        'title' => 'Pagination', 'subtitle' => 'Components', 'message' => 'Halaman Pagination.'
    ])->name('components.pagination');
    Route::view('/components/progress', 'pages.page', [
        'title' => 'Progress', 'subtitle' => 'Components', 'message' => 'Halaman Progress.'
    ])->name('components.progress');
    Route::view('/components/spinners', 'pages.page', [
        'title' => 'Spinners', 'subtitle' => 'Components', 'message' => 'Halaman Spinners.'
    ])->name('components.spinners');
    Route::view('/components/tooltips', 'pages.page', [
        'title' => 'Tooltips', 'subtitle' => 'Components', 'message' => 'Halaman Tooltips.'
    ])->name('components.tooltips');

    Route::view('/forms', 'pages.page', [
        'title' => 'Forms',
        'subtitle' => 'Forms',
        'message' => 'Halaman Forms.'
    ])->name('forms');

    // Forms subpages
    Route::view('/forms/elements', 'pages.page', [
        'title' => 'Form Elements', 'subtitle' => 'Forms', 'message' => 'Halaman Form Elements.'
    ])->name('forms.elements');
    Route::view('/forms/layouts', 'pages.page', [
        'title' => 'Form Layouts', 'subtitle' => 'Forms', 'message' => 'Halaman Form Layouts.'
    ])->name('forms.layouts');
    Route::view('/forms/editors', 'pages.page', [
        'title' => 'Form Editors', 'subtitle' => 'Forms', 'message' => 'Halaman Form Editors.'
    ])->name('forms.editors');
    Route::view('/forms/validation', 'pages.page', [
        'title' => 'Form Validation', 'subtitle' => 'Forms', 'message' => 'Halaman Form Validation.'
    ])->name('forms.validation');

    Route::view('/tables', 'pages.page', [
        'title' => 'Tables',
        'subtitle' => 'Tables',
        'message' => 'Halaman Tables.'
    ])->name('tables');

    // Tables subpages
    Route::view('/tables/general', 'pages.page', [
        'title' => 'General Tables', 'subtitle' => 'Tables', 'message' => 'Halaman General Tables.'
    ])->name('tables.general');
    Route::view('/tables/data', 'pages.page', [
        'title' => 'Data Tables', 'subtitle' => 'Tables', 'message' => 'Halaman Data Tables.'
    ])->name('tables.data');

    Route::view('/charts', 'pages.page', [
        'title' => 'Charts',
        'subtitle' => 'Charts',
        'message' => 'Halaman Charts.'
    ])->name('charts');

    // Charts subpages
    Route::view('/charts/chartjs', 'pages.page', [
        'title' => 'Chart.js', 'subtitle' => 'Charts', 'message' => 'Halaman Chart.js.'
    ])->name('charts.chartjs');
    Route::view('/charts/apexcharts', 'pages.page', [
        'title' => 'ApexCharts', 'subtitle' => 'Charts', 'message' => 'Halaman ApexCharts.'
    ])->name('charts.apexcharts');
    Route::view('/charts/echarts', 'pages.page', [
        'title' => 'ECharts', 'subtitle' => 'Charts', 'message' => 'Halaman ECharts.'
    ])->name('charts.echarts');

    Route::view('/icons', 'pages.page', [
        'title' => 'Icons',
        'subtitle' => 'Icons',
        'message' => 'Halaman Icons.'
    ])->name('icons');

    // Icons subpages
    Route::view('/icons/bootstrap', 'pages.page', [
        'title' => 'Bootstrap Icons', 'subtitle' => 'Icons', 'message' => 'Halaman Bootstrap Icons.'
    ])->name('icons.bootstrap');
    Route::view('/icons/remix', 'pages.page', [
        'title' => 'Remix Icons', 'subtitle' => 'Icons', 'message' => 'Halaman Remix Icons.'
    ])->name('icons.remix');
    Route::view('/icons/boxicons', 'pages.page', [
        'title' => 'Boxicons', 'subtitle' => 'Icons', 'message' => 'Halaman Boxicons.'
    ])->name('icons.boxicons');

    Route::view('/pages', 'pages.page', [
        'title' => 'Pages',
        'subtitle' => 'Pages',
        'message' => 'Halaman Pages.'
    ])->name('pages');

    Route::view('/profile', 'pages.page', [
        'title' => 'Profile',
        'subtitle' => 'Profile',
        'message' => 'Halaman Profile.'
    ])->name('profile');

    Route::view('/faq', 'pages.page', [
        'title' => 'F.A.Q',
        'subtitle' => 'F.A.Q',
        'message' => 'Halaman F.A.Q.'
    ])->name('faq');

    Route::view('/contact', 'pages.page', [
        'title' => 'Contact',
        'subtitle' => 'Contact',
        'message' => 'Halaman Contact.'
    ])->name('contact');

    Route::view('/blank', 'pages.page', [
        'title' => 'Blank',
        'subtitle' => 'Blank',
        'message' => 'Halaman Blank.'
    ])->name('blank');

    Route::view('/error-404', 'pages.page', [
        'title' => 'Error 404',
        'subtitle' => 'Error 404',
        'message' => 'Halaman Error 404.'
    ])->name('error404');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
