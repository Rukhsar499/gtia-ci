<?php

namespace App\Models;

use CodeIgniter\Model;

class Blogmanagement extends Model
{  
    protected $table = 'blogs';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    // Disable CI4 automatic protection when raw queries are used
    protected $allowedFields = [];

    public function getBlogList($status = null)
    {
        if ($status !== null) {
            $sql = "SELECT B.*, BC.category_name AS category_name, BCS.category_name AS sub_category_name 
                    FROM blogs AS B
                    LEFT JOIN blog_category AS BC ON B.category_id = BC.id 
                    LEFT JOIN blog_category AS BCS ON B.sub_category_id = BCS.id
                    WHERE B.status = ?
                    ORDER BY B.id DESC";
            return $this->query($sql, [$status])->getResultArray();
        } else {
            $sql = "SELECT B.*, BC.category_name AS category_name, BCS.category_name AS sub_category_name 
                    FROM blogs AS B
                    LEFT JOIN blog_category AS BC ON B.category_id = BC.id 
                    LEFT JOIN blog_category AS BCS ON B.sub_category_id = BCS.id
                    WHERE B.status <> 'DELETED'
                    ORDER BY B.id DESC";
                    // echo $sql;
                    // die();
             return $this->query($sql)->getResultArray();
        }
    }

    public function getBlogDetails($blogid, $status = null)
    {
        if ($status !== null) {
            $sql = "SELECT * FROM blogs WHERE id = ?";
            return $this->query($sql, [$blogid])->getResultArray();
        } else {
            $sql = "SELECT * FROM blogs WHERE id = ? AND status = ?";
            return $this->query($sql, [$blogid, $status])->getResultArray();
        }
    }

    public function getBlogDetailsByURLName($blogName, $status = null)
    {
        if ($status === null) {
            $sql = "SELECT * FROM blogs WHERE blog_url_title = ?";
            return $this->query($sql, [$blogName])->getResultArray();
        } else {
            $sql = "SELECT * FROM blogs WHERE blog_url_title = ? AND status = ?";
            return $this->query($sql, [$blogName, $status])->getResultArray();
        }
    }
}
