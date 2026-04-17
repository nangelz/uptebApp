<?php
require_once ("../db/conect.php");

$sql= "SELECT users.user_id, users.username,users.role_id,users.user_email,users.status_user, 
info_user.infoUs_id, info_user.user_id, info_user.name_us, info_user.user_lastname, roles.role_id,
roles.role_code, roles.role_name FROM users INNER JOIN info_user INNER JOIN roles";
$viewus= $this->pdo->prepare($sql);
$viewus->execute();
$view=$viewus->fetch(PDO::FETCH_ASSOC);
// $conn = mysqli_connect("localhost", "root", "", "uptebapp");
$output= '';
// $sql = "SELECT * FROM users INNER JOIN info_user INNER JOIN roles";
// $result = mysqli_query($connect,$sql);
$output .='
<table class="table table-striped table-sm">
<thead>
  <tr>
    <th scope="col">ID</th>
    <th scope="col">Nombre</th>
    <th scope="col">Apellido</th>
    <th scope="col">Email</th>
    <th scope="col">Role</th>
    <th scope="col">Estado</th>
    <th scope="col">Acciones</th>
  </tr>
</thead>';

        $output .= '
      
        <tbody>
        '.<?php foreach($view AS $row){?>.'
            <tr>
            <td>'.<?php echo $view['user_id'];?>.'</td>
            <td>.'<?php echo $view['name_us'];?>.'</td>
            <td>.'<?php echo $view['user_lastname'];?>.'</td>
            <td>.'<?php echo $view['user_email'];?>.'</td>
            <td>.'<?php echo $view['role_name'];?>.'</td>
            <td>.'<?php echo $view['status_user'];?>.'</td>
            <td>
              <button name="btn-delete" id="btn_delete"
            </td>
            </tr>
            '.<?php };?>.'
      </tbody>
    </table>';
?>