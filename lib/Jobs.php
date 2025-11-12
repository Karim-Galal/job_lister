<?php

class Jobs {
  private $db;

  public function __construct(){
    
    $this-> db = new Database;
  }

  public function getAllJobs() {

    $this-> db-> query('SELECT jobs.* , categories.name as cname
                        FROM jobs
                        INNER JOIN categories
                        ON jobs.category_id = categories.id
                        ORDER BY date DESC');

    $results = $this -> db -> resultSet();
    return $results;
  }

  public function getJob($job_id) {
    $this -> db -> query("SELECT * FROM jobs WHERE id = :id");

    $this -> db -> bind(':id', $job_id);

    $row = $this -> db -> single();
    return $row;
  }

  public function getByCategory($cat) {
    // $this-> db -> query("SELECT * FROM jobs WHERE category_id = $cat");
    $this-> db-> query("SELECT jobs.* , categories.name as cname
                        FROM jobs
                        INNER JOIN categories
                        ON jobs.category_id = categories.id
                        WHERE jobs.category_id = $cat
                        ORDER BY date DESC");

    $res = $this -> db -> resultSet();

    return $res;
  }

  public function getCategories() {

    $this -> db -> query('SELECT * FROM categories');

    $results = $this -> db -> resultSet();

    return $results;
  }

  public function getCategory($cat) {
    $this -> db -> query("SELECT * FROM categories WHERE id = :id");

    $this -> db -> bind(':id', $cat);

    $row = $this -> db -> single();
    
    return $row;
  }

  // create job 
  public function create($data) {
    $this -> db -> query('INSERT INTO jobs 
                              ( category_id, job_title , `description`,  company,  salary,  `location`,  contact_user,  contact_email) 
                      VALUES (:category_id, :job_title , :description, :company, :salary, :location, :contact_user, :contact_email) ');
    
    $this -> db -> bind(':category_id',$data['category_id']);
    $this -> db -> bind(':job_title',$data['job_title']);
    $this -> db -> bind(':description',$data['description']);
    $this -> db -> bind(':company',$data['company']);
    $this -> db -> bind(':salary',$data['salary']);
    $this -> db -> bind(':location',$data['location']);
    $this -> db -> bind(':contact_user',$data['contact_user']);
    $this -> db -> bind(':contact_email',$data['contact_email']);
    

    return ( $this -> db -> execute() ) ? true : false;
  }

  public function delete ($id) {
    $this -> db -> query("DELETE FROM jobs WHERE id = :id");
    $this -> db -> bind(':id', $id);

    return ( $this -> db -> execute() ) ? true : false;
  }

  public function update( $job_id, $data) {
    $this -> db -> query('UPDATE jobs SET  
        category_id = :category_id,
        job_title = :job_title , 
        `description` = :description,
        company = :company,
        salary = :salary,
        `location` = :location,
        contact_user = :contact_user,
        contact_email = :contact_email
        WHERE id = :id');

$this -> db -> bind(':id',$job_id);
$this -> db -> bind(':category_id',$data['category_id']);
$this -> db -> bind(':job_title',$data['job_title']);
$this -> db -> bind(':description',$data['description']);
$this -> db -> bind(':company',$data['company']);
$this -> db -> bind(':salary',$data['salary']);
$this -> db -> bind(':location',$data['location']);
$this -> db -> bind(':contact_user',$data['contact_user']);
$this -> db -> bind(':contact_email',$data['contact_email']);


return ( $this -> db -> execute() ) ? true : false;
  }
}