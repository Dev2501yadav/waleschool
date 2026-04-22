<?php
class Backup extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->dbutil(); // Load database utility
    }

//     public function database() {
//     log_message('info', 'Cron Job Started: Database backup initiated');

//     $prefs = array(
//         'format'      => 'zip',
//         'filename'    => 'my_db_backup.sql'
//     );

//     // Try-catch block for error handling
//     try {
//         $this->load->dbutil();
//         $backup = $this->dbutil->backup($prefs);

//         if (!$backup) {
//             log_message('error', 'Database backup failed: No data returned from backup process');
//             return;
//         }

//         $backupFileName = 'db_backup_' . date("Y-m-d-H-i-s") . '.zip';
//         $backupPath = './Backup/' . $backupFileName;

//         if (write_file($backupPath, $backup)) {
//             log_message('info', "Database backup successful: Saved to $backupPath");
//         } else {
//             log_message('error', "Database backup failed: Unable to write file to $backupPath");
//         }

//     } catch (Exception $e) {
//         log_message('error', 'Database backup error: ' . $e->getMessage());
//     }
// }


    //   public function database()
    //     {
    //         error_reporting(E_ALL);
    //         ini_set('display_errors', 1);
    //         $backupDir = FCPATH . "Backup/";
    //         if (!is_dir($backupDir)) {
    //             mkdir($backupDir, 0777, true);
    //         }
        
    //         $filename = "db_backup_" . date("Y-m-d-H-i-s") . ".sql";
        
    //         $db = $this->db->database;
    //         $user = $this->db->username;
    //         $pass = $this->db->password;
    //         $host = $this->db->hostname;
        
    //         $path = $backupDir . $filename;
        
    //         $command = "mysqldump -h {$host} -u {$user} -p'{$pass}' {$db} > {$path}";
    //         exec($command, $output, $result);
        
    //         if ($result === 0) {
    //             log_message('info', "Database backup successful: {$path}");
    //         } else {
    //             log_message('error', "Database backup FAILED. Exec returned code: {$result}");
    //         }
    //     }
    
    public function database()
    {
   
    
        $backupDir = FCPATH . "Backup/";
        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }
    
        $filename = "db_backup_" . date("Y-m-d-H-i-s") . ".sql";
    
        $prefs = array(
            'format'      => 'txt',
            'filename'    => $filename
        );
    
        $backup = $this->dbutil->backup($prefs);
    
        $path = $backupDir . $filename;
    
        $this->load->helper('file');
        write_file($path, $backup);
    
        if (file_exists($path)) {
            log_message('info', "Database backup successful: {$path}");
            // echo "Backup created successfully";
        } else {
            log_message('error', "Database backup FAILED.");
            // echo "Backup failed";
        }
    }

}
