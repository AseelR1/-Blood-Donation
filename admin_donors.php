<?php
include 'template/header.php';
if(!isset($_SESSION['type']) || ($_SESSION['type'] !='admin')){
    header('location:index.php');
    exit();
}
$id = $_SESSION['user_id'];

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
                    <h2>المتبرعين</h2>
                    <ol>
                        <li><a href="index.php">الصفحة الشخصية</a></li>
                        <li>المتبرعين</li>
                    </ol>
                </div>

            </div>
    </section><!-- End Breadcrumbs Section -->

    <section class="inner-page">
        <div class="container">
            <div class="row no-gutters" dir="rtl" style="text-align: right">
                <?php include "template/sidebar.php"; ?>
                <div class="col-lg-9" style="padding:0px;margin-right: 50px">
                    <table class="table table-hover table-bordered">
                        <thead>
                        <tr style="background: #f04527;color: #fff">
                            <th scope="col">#</th>
                            <th scope="col">الاسم</th>
                            <th scope="col">البريد الالكتروني</th>
                            <th scope="col">الهاتف</th>
                            <th scope="col">الجنس</th>
                            <th scope="col">تاريخ الميلاد</th>
                            <th scope="col">فصيلة الدم</th>
                            <th scope="col">الامراض</th>
                            <th scope="col">العمليات</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        $cnt = 1;
                        $sql = "select * from `donor` order by id desc";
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
                                        <?php echo $row['email']; ?>
                                    </td>
                                    <td>
                                        <?php echo $row['mobile']; ?>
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
                                        <?php echo $row['diseases']; ?>
                                    </td>
                                    <td>
                                        <a href="admin_donor_delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirm('هل انت متأكد من الحذف ؟')">حذف</a>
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