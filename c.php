<?php 
include "connect_to_mysqli.php";

$sqli = "SELECT * FROM kod";
$sqli2 = mysqli_query($con, $sqli);

while ($row = mysqli_fetch_array($sqli2)) {

  $id   = $row["id"];   					
  $name = $row['name'];
  $user = $row['age'];
  $code = $row['code'];
  $all  = $row['price'];
  $cat  = $row['cat'];
  $codd = $row['cod'];
  $all2 = $row['pack'];
  $wee  = 'lists/'.$row['filename'];

  echo "
  <tr>
    <td>$name</td>
    <td>$all</td>
    <td>$cat</td>
    <td><img src='$wee' style='width:50px; height:50px; border-radius:5px;'></td>
    <td>
      <button class='btn btn-sm btn-outline-secondary' data-bs-toggle='modal' data-bs-target='#$code'>
        <i class='bi bi-pencil'></i>
      </button>
  ";

  echo "
  <div class='modal fade' id='$code' tabindex='-1'>
    <div class='modal-dialog'>
      <div class='modal-content p-3'>
        <div class='modal-header border-0'>
          <h4 class='modal-title fw-bold'>Edit Menu</h4>
          <button type='button' class='btn-close' data-bs-dismiss='modal'></button>
        </div>

        <div class='modal-body'>
          <form action='' method='post' enctype='multipart/form-data'>
            <input type='hidden' name='nam' value='$code'>

            <div class='mb-3'>
              <label class='form-label fw-semibold'>Name</label>
              <input type='text' name='name' value='$name' class='form-control'>
            </div>

            <div class='mb-3'>
              <label class='form-label fw-semibold'>Quantity</label>
              <input type='number' name='quan' value='$user' class='form-control'>
            </div>

            <div class='mb-3'>
              <label class='form-label fw-semibold'>Price (#)</label>
              <input type='number' name='amount' value='$all' class='form-control'>
            </div>

            <div class='mb-3'>
              <label class='form-label fw-semibold'>Pack</label>
              <input type='text' name='amon' value='$all2' class='form-control'>
            </div>

            <input type='hidden' name='cod' value='$codd'>

            <div class='mb-3'>
              <label class='form-label fw-semibold'>Choose Category</label>
              <select class='form-select' name='cat'>
                <option>Select Category</option>";

                
                $cat_sql = "SELECT * FROM cat";
                $cat_result = mysqli_query($con, $cat_sql);
                while ($cat_row = mysqli_fetch_assoc($cat_result)) {
                  $cat_name = $cat_row['item']; 
                
                 
                  echo "<option >$cat_name</option>";
                }

  echo "
              </select>
            </div>

            <div class='mb-3'>
              <label class='form-label fw-semibold'>Image</label>
              <input type='file' name='file1' class='form-control'>
            </div>

            <div class='modal-footer border-0'>
              <button type='submit' class='btn btn-create' id='submitMenu'>Submit</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <button class='btn btn-sm btn-outline-danger delete-btn'>
    <i class='bi bi-trash'></i>
  </button>
  </td>
 </tr>
";
}
?>