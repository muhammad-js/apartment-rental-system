<?php
// lib/src/ViewLeases.php
namespace app\src;

use app\assets\DB;

class ViewLeases {
    private $ownerID;
    private $con;

    public function __construct() {
        $this->ownerID = $_SESSION['id'];
        $this->con = DB::getInstance();
    }

    // Show all leases for the landlord
    public function showLandlordLeases() {
        $leases = $this->con->select(
            "l.id, l.start_date, l.end_date, l.status, l.pdf_path, t.tenant_name, p.title as property_title",
            "leases l JOIN tenants t ON l.tenant_id = t.id JOIN properties p ON l.property_id = p.id",
            "WHERE l.landlord_id = ? ORDER BY l.created_at DESC",
            $this->ownerID
        );
        if ($leases->num_rows < 1) {
            echo '<p class="text-center text-rose-500">No leases found.</p>';
            return;
        }
        echo '<table class="w-full table-auto border-collapse"><thead><tr><th>Tenant</th><th>Property</th><th>Start</th><th>End</th><th>Status</th><th>PDF</th><th>Action</th></tr></thead><tbody>';
        while ($lease = $leases->fetch_object()) {
            echo '<tr>';
            echo '<td>' . htmlspecialchars($lease->tenant_name) . '</td>';
            echo '<td>' . htmlspecialchars($lease->property_title) . '</td>';
            echo '<td>' . htmlspecialchars($lease->start_date) . '</td>';
            echo '<td>' . htmlspecialchars($lease->end_date) . '</td>';
            echo '<td>' . ucfirst($lease->status) . '</td>';
            echo '<td><a class="text-sky-500 underline" href="/' . htmlspecialchars($lease->pdf_path) . '" target="_blank">Download</a></td>';
            // Show terminate button only if lease is active
            echo '<td>';
            if (strtolower($lease->status) === "active") {
                echo '<form method="POST" action="terminate-lease.php" onsubmit="return confirm(\'Are you sure you want to terminate this lease?\');">';
                echo '<input type="hidden" name="lease_id" value="' . (int)$lease->id . '">';
                echo '<button type="submit" class="text-red-600 underline">Terminate</button>';
                echo '</form>';
            } else {
                echo '-';
            }
            echo '</td>';
            echo '</tr>';
        }
        echo '</tbody></table>';
    }
}
