<?php
// tenant-dashboard.php: Tenant dashboard to view/download leases

require_once("../includes/Header.php");

use app\src\ViewTenantLeases;

// Check if tenant is logged in (adjust session key as needed)
if (!isset($_SESSION['tenant_id'])) {
    header("Location: /login.php");
    exit();
}

$tenantId = $_SESSION['tenant_id'];
$leases = new ViewTenantLeases();
?>

<main class="min-h-[60vh] py-12 px-4 lg:px-[10%] dark:bg-slate-900 dark:text-slate-300">
    <h1 class="header text-2xl mb-8">My Leases</h1>
    <?php $leases->showTenantLeases($tenantId); ?>
</main>

<?php require_once("../includes/Footer.php"); ?>
