<?php
// lib/src/ViewTenantLeases.php
namespace app\src;

use app\assets\DB;

class ViewTenantLeases {
    private $tenantID;
    private $con;

    public function __construct() {
        $this->tenantID = $_SESSION['id'];
        $this->con = DB::getInstance();
    }

    // Show all leases for the tenant
    public function showTenantLeases() {
        $leases = $this->con->select(
            "l.id, l.start_date, l.end_date, l.status, l.pdf_path, p.title as property_title, lan.name as landlord_name",
            "leases l JOIN properties p ON l.property_id = p.id JOIN landlords lan ON l.landlord_id = lan.id",
            "WHERE l.tenant_id = ? ORDER BY l.created_at DESC",
            $this->tenantID
        );
        if ($leases->num_rows < 1) {
            echo '<p class="text-center text-rose-500">No leases found.</p>';
            return;
        }
        echo '<table class="w-full table-auto border-collapse"><thead><tr><th>Landlord</th><th>Property</th><th>Start</th><th>End</th><th>Status</th><th>PDF</th></tr></thead><tbody>';
        while ($lease = $leases->fetch_object()) {
            echo '<tr>';
            echo '<td>' . htmlspecialchars($lease->landlord_name) . '</td>';
            echo '<td>' . htmlspecialchars($lease->property_title) . '</td>';
            echo '<td>' . htmlspecialchars($lease->start_date) . '</td>';
            echo '<td>' . htmlspecialchars($lease->end_date) . '</td>';
            echo '<td>' . ucfirst($lease->status) . '</td>';
            echo '<td><a class="text-sky-500 underline" href="/' . htmlspecialchars($lease->pdf_path) . '" target="_blank">Download</a></td>';
            echo '</tr>';
        }
        echo '</tbody></table>';
    }
}
