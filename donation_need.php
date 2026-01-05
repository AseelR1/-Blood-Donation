<?php
include 'template/header.php';
if(!isset($_SESSION['type']) || ($_SESSION['type'] =='admin')){
    header('location:index.php');
    exit();
}
$id = $_SESSION['user_id'];
if(isset($_POST['add'])){
    $errors = array();
    $user_id = $_SESSION['user_id'];
    $need_id = $_POST['need'];
    $blood_donation = get_blood($user_id,'donor');
    $blood_needed   = get_blood($need_id,'needy');
    $blood_accept = check_donation($blood_donation,$blood_needed);
    if(!in_array($blood_needed,$blood_accept)){
        $error_blood = implode(',',$blood_accept);
        $errors['blood'] = "لايمكن التبرع لهذا المحتاج لأن فصيلة دمك $blood_donation تتبرع لفصائل الدم التالية فقط ($error_blood)";
    }
    if(empty($errors)){
        $sql = "INSERT INTO `donation` (`donorid`,`needyid`,`status`) VALUES ('$user_id','$need_id','0')";
        if ($conn->query($sql) == TRUE) {
            header('location:donor_all.php');
            exit();
        } else {
            echo $conn->error . '<br>';
            echo $sql;
        }
    }

}
if(isset($_POST['add_bank'])){
    $user_id = $_SESSION['user_id'];
    $need_id = -1;
    $sql = "INSERT INTO `donation` (`donorid`,`needyid`,`status`) VALUES ('$user_id','$need_id','0')";
    if ($conn->query($sql) == TRUE) {
        header('location:donor_all.php');
        exit();
    } else {
        echo $conn->error . '<br>';
        echo $sql;
    }
}
?>

    <body>

<?php
include 'template/navbar_out.php';
?>

    <main id="main">

        <!-- ======= Breadcrumbs Section ======= -->
        <section class="breadcrumbs">
            <div class="container">

                <div class="d-flex justify-content-between align-items-center" dir="rtl">
                    <h2>التبرع</h2>
                    <ol>
                        <li><a href="index.php">الصفحة الشخصية</a></li>
                        <li>التبرع</li>
                    </ol>
                </div>

            </div>
        </section><!-- End Breadcrumbs Section -->

        <section class="inner-page">
            <div class="container">
                <div class="row no-gutters" dir="rtl" style="text-align: right">
                    <?php include "template/sidebar.php"; ?>
                    <div class="col-lg-9" style="padding:0px;margin-right: 50px">
                        <?php
                            if(isset($errors)){
                                foreach ($errors as $error){ ?>
                                    <div class="alert alert-danger">
                                        <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                        <strong>خطأ!</strong> <?php echo $error; ?>
                                    </div>
                                <?php    }
                            }
                            ?>
                        <table class="table table-hover table-bordered">
                            <thead>
                            <form action="" method="get">
                                <tr style="background: #40bbc0;color: #fff">
                                    <td></td>
                                    <td scope="col">
                                        <div class="form-group" style="margin-bottom:0">
                                            <input type="text" class="form-control" style="margin: 0" maxlength="30" value="<?php if(isset($_GET['fname'])){ echo $_GET['fname'];}?>" name="fname"  aria-describedby="emailHelp" placeholder="الاسم الاول" >
                                        </div>
                                    </td>
                                    <td scope="col">
                                        <div class="form-group" style="margin-bottom:0">
                                            <input type="text" class="form-control" style="margin: 0" maxlength="30" value="<?php if(isset($_GET['lname'])){ echo $_GET['lname'];}?>" name="lname"  aria-describedby="emailHelp" placeholder="الاسم الاخير">
                                        </div>
                                    </td>
                                    <td scope="col">
                                        <div class="form-group" style="margin-bottom:0">
                                            <button style="margin: 0" type="submit" class="btn btn-secondary" name="register">بحث</button>
                                        </div>
                                    </td>
                                    <td></td>
                                    <td></td>
                            </form>
                                    <td>
                                        <form action="" method="post">
                                            <div class="form-group" style="margin-bottom:0">
                                                <input type="submit" name="add_bank" class="btn btn-primary" value=" تبرع لبنك الدم +">
                                            </div>
                                        </form>
                                    </td>
                                </tr>

                            <tr style="background: #f04527;color: #fff">
                                <th scope="col">#</th>
                                <th scope="col">الاسم</th>
                                <th scope="col">الجنس</th>
                                <th scope="col">تاريخ الميلاد</th>
                                <th scope="col">فصيلة الدم</th>
                                <th scope="col">الوحدات</th>
                                <th scope="col">العمليات</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            $cnt = 1;
                            $where = ' WHERE 1=1 ';
                            if(isset($_GET['fname']) && !empty(trim($_GET['fname']))){
                                $fname = mysqli_real_escape_string($conn,trim($_GET['fname']));
                                $where .=" and fname like '%$fname%' ";
                            }
                            if(isset($_GET['lname']) && !empty(trim($_GET['lname']))){
                                $lname = mysqli_real_escape_string($conn,trim($_GET['lname']));
                                $where .=" and lname like '%$lname%' ";
                            }



                            $sql = "select * from `needy` $where order by id desc";
                            $result = $conn->query($sql);
                            if($result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    ?>
                                    <tr>
                                        <th scope="row">
                                            <?php echo $cnt++; ?>
                                        </th>
                                        <td>
                                            <?php echo $row['fname'].' '.$row['mname'].' '.$row['lname']; ?>
                                        </td>
                                        <td>
                                            <?php if($row['gender'] == 'male'){
                                                echo 'ذكر';
                                            }else{
                                                echo 'انثى';
                                            }?>
                                        </td>
                                        <td>
                                            <?php echo $row['birthdate']; ?>
                                        </td>
                                        <td>
                                            <?php echo $row['bloodtype']; ?>
                                        </td>
                                        <td>
                                            <?php echo $row['units']; ?>
                                        </td>
                                        <td>
                                            <form action="" method="post">
                                                <input type="hidden" value="<?php echo $row['id']; ?>" name="need">
                                                <input type="submit" name="add" class="btn btn-dark" value="تبرع">
                                            </form>
                                        </td>
                                    </tr>
                                <?php }}else{ ?>
                                <tr>
                                    <td colspan="12">
                                        لايوجد بيانات حاليا...
                                    </td>
                                </tr>
                            <?php } ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </section>

    </main><!-- End #main -->

    <!-- ======= Footer ======= -->
<?php
include 'template/footer.php'
?>