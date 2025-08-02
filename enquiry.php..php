<?php include 'connection.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Enquiry Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #c4e0e5, #4ca1af);
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button {
      padding: 0.3em 1em;
      margin-left: 2px;
    }
    .btn-edit {
      background-color: #ffc107;
      color: #000;
    }
    .btn-delete {
      background-color: #dc3545;
      color: #fff;
    }
  </style>
</head>
<body>
<div class="container mt-5">
  <h3 class="text-center mb-4">Enquiry Form</h3>
  <table id="attendanceTable" class="table table-bordered table-striped table-hover">
    <thead class="table-dark">
      <tr>
        
        <th>Name</th>
        <th>Phone Number</th>
        <th>Email</th>
        <th>Date OF Enqiry</th>
        <th>Your Message</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php
        $sql = "SELECT * FROM attendance ORDER BY date DESC";
        $result = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_assoc($result)) {
          <tr>
                  <td>Kunal Varkute</td>
                  <td>1234567890</td>
                  <td>Kunal123@gmail.com</td>
                  <td>20-07-2025</td>
                  <td>Hii</td>
                  <td>
                    <a href='edit_attendance.php?id={$row['id']}' class='btn btn-sm btn-edit'>Edit</a>
                    <a href='delete_attendance.php?id={$row['id']}' class='btn btn-sm btn-delete' onclick=\"return confirm('Are you sure?')\">Delete</a>
                  </td>
                </tr>"
              <tr>

                  <td>Jayesh Godambe</td>
                  <td>0987654321</td>
                  <td>Jayesh123@gmail.com</td>
                  <td>22-07-2025</td>
                  <td>Hello</td>
                  <td>
                    <a href='edit_attendance.php?id={$row['id']}' class='btn btn-sm btn-edit'>Edit</a>
                    <a href='delete_attendance.php?id={$row['id']}' class='btn btn-sm btn-delete' onclick=\"return confirm('Are you sure?')\">Delete</a>
                  </td>
                </tr>"        

                <tr>
                  <td>Bhargav Jagre</td>
                  <td>7493038494</td>
                  <td>Bhargav123@gmail.com</td>
                  <td>23-07-2025</td>
                  <td>Hie</td>
                  <td>
                    <a href='edit_attendance.php?id={$row['id']}' class='btn btn-sm btn-edit'>Edit</a>
                    <a href='delete_attendance.php?id={$row['id']}' class='btn btn-sm btn-delete' onclick=\"return confirm('Are you sure?')\">Delete</a>
                  </td>
                </tr>" 

                 <tr>

                   <td>Anamika Yadav</td>
                  <td>7484938494</td>
                  <td>Anamika123@gmail.com</td>
                  <td>25-07-2025</td>
                  <td>Have A nice Day</td>
                  <td>
                    <a href='edit_attendance.php?id={$row['id']}' class='btn btn-sm btn-edit'>Edit</a>
                    <a href='delete_attendance.php?id={$row['id']}' class='btn btn-sm btn-delete' onclick=\"return confirm('Are you sure?')\">Delete</a>
                  </td>
                </tr>"      

                 <tr>

                 <td>Raj BHere</td>
                  <td>9383273928</td>
                  <td>Raj Bhere123@gmail.com</td>
                  <td>29-07-2025</td>
                  <td>Nice TO Meet You</td>
                  <td>
                    <a 
                    <a href='edit_attendance.php?id={$row['id']}' class='btn btn-sm btn-edit'>Edit</a>
                    <a href='delete_attendance.php?id={$row['id']}' class='btn btn-sm btn-delete' onclick=\"return confirm('Are you sure?')\">Delete</a>
                  </td>  
        
      
    </tbody>
  </table>
</div>

<!-- JS Files -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
  $(document).ready(function () {
    $('#attendanceTable').DataTable();
  });
