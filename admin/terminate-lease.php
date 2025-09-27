<?php
// admin/terminate-lease.php: Handles lease termination by landlord
session_start();

require_once("../lib/assets/DB.php");
require_once("../lib/assets/Mailer.php");

use app\assets\DB;
use app\assets\Mailer;

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['lease_id'])) {
    $leaseId = (int)$_POST['lease_id'];
    $db = DB::getInstance();

    // Update lease status to terminated
    $db->update("leases", "status = ?", "WHERE id = ?", 'terminated', $leaseId);

    // Fetch tenant email for notification
    $lease = $db->select(
        "l.id, t.email, t.tenant_name, p.title as property_title",
        "leases l JOIN tenants t ON l.tenant_id = t.id JOIN properties p ON l.property_id = p.id",
        "WHERE l.id = ?",
        $leaseId
    );
    if ($lease && $lease->num_rows > 0) {
        $row = $lease->fetch_object();
        $to = $row->email;
        $subject = "Lease Terminated";
        $body = "Dear {$row->tenant_name},<br>Your lease for property '{$row->property_title}' has been terminated by the landlord. Please contact support for details.";
        // Fetch landlord email from database
        $landlord = $db->select("email, name", "landlords", "WHERE id = ?", $_SESSION['id']);
        $fromEmail = "noreply@yourdomain.com";
        $fromName = "HousingQuest";
        if ($landlord && $landlord->num_rows > 0) {
            $landlordRow = $landlord->fetch_object();
            $fromEmail = $landlordRow->email;
            $fromName = $landlordRow->name;
        }
        Mailer::sendMail($to, $subject, $body, $fromEmail, $fromName);
    }

    header("Location: index.php?lease_terminated=1");
    exit();
} else {
    header("Location: index.php");
    exit();
}
