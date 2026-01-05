<?php
include 'template/header.php';
if(!isset($_SESSION['type']) || ($_SESSION['type'] =='admin')){
    header('location:index.php');
    exit();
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
                    <h2>التبرعات</h2>
                    <ol>
                        <li><a href="index.php">الصفحة الشخصية</a></li>
                        <li>التبرعات</li>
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
                                <tr style="background: #f04527;color: #fff">
                                    <th scope="col">#</th>
                                    <th scope="col">جهة التبرع</th>
                                    <th scope="col">تاريخ التبرع</th>
                                    <th scope="col">حالة التبرع</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php

                            $cnt = 1;
                            $id = $_SESSION['user_id'];
                            $sql = "select needy.*,donation.needyid,donation.date as dateDontaion,donation.status from `donation` left join needy on needy.id=donation.needyid  where donation.donorid=$id order by donation.id desc";
                            $result = $conn->query($sql);
                            if($result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    ?>
                                    <tr>
                                        <th scope="row">
                                            <?php echo $cnt++; ?>
                                        </th>
                                        <td>
                                            <?php
                                            if($row['needyid'] == -1) {
                                                echo 'التبرع لبنك الدم';
                                            }else{
                                                echo $row['fname'] . ' ' . $row['mname'] . ' ' . $row['lname'];
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <?php
                                            if(!empty($row['dateDontaion'])) {
                                                echo $row['dateDontaion'];
                                            }else{
                                                echo 'لم يتم تحديد التاريخ';
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <?php
                                            if($row['status'] == 0){ ?>
                                                <a class="btn btn-warning" style="color: #fff">قيد الانتظار</a>
                                            <?php
                                            }elseif ($row['status'] == 1){ ?>
                                                <a class="btn btn-success" style="color: #fff">مغلقة</a>
                                            <?php
                                            }else{ ?>
                                                <a class="btn btn-danger" style="color: #fff">تم الرفض</a>
                                            <?php }

                                            ?>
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