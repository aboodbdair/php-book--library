<?php

session_start();
//بنشغل السيشن


function sanitizeString($var){
//عملنا دالة اسمها sanitizeString عشان ننظف الكلام اللي بدخل من المستخدم
$var = trim($var);
//trim بتشيل الفراغات من أول النص وآخره
$var = strip_tags($var);
//strip_tags بتشيل أي HTML tags ممكن المستخدم يكتبها
$var = htmlentities($var);
//htmlentities بتحول الرموز الخاصة لشكل آمن عشان ما تشتغل ككود
return $var;
}


$genres = array("Science","Fiction","History","Biography","Non-Fiction");
//عملنا مصفوفة فيها أنواع الكتب المسموحة


if(!isset($_SESSION['books']))
//بنفحص لو ما في كتب مخزنة في السيشن
{
$_SESSION['books'] = array(
//لو ما في كتب، بنحط الكتب الافتراضية في السيشن
array("id"=>1,"title"=>"The Great Gatsby","author"=>"F. Scott Fitzgerald","genre"=>"Fiction","year"=>1925,"pages"=>180),
//أول كتاب فيه id وعنوان ومؤلف ونوع وسنة وصفحات
array("id"=>2,"title"=>"A Brief History of Time","author"=>"Stephen Hawking","genre"=>"Science","year"=>1988,"pages"=>212),
//ثاني كتاب
array("id"=>3,"title"=>"Steve Jobs","author"=>"Walter Isaacson","genre"=>"Biography","year"=>2011,"pages"=>656)
//ثالث كتاب
);
}


$books = $_SESSION['books'];
//جبنا الكتب من السيشن وحطيناها في متغير اسمه books
$title = "";
$author = "";
$genre = "";
$year = "";
$pages = "";
$titleErr = "";
$authorErr = "";
$genreErr = "";
$yearErr = "";
$pagesErr = "";
$message = "";


$edit = false;
//هذا المتغير بقول هل إحنا في وضع تعديل ولا لا بالبداية لا



$edit_id = 0;
// رقم الكتاب اللي بدنا نعدله، بالبداية صف



if(isset($_SESSION['message']))
//لو في رسالة مخزنة في السيشن
{
    $message = $_SESSION['message'];
    // حط الرسالة في متغير message عشان نعرضها
    unset($_SESSION['message']);
    // احذف الرسالة من السيشن عشان ما تضل تظهر كل مرة
}
if(isset($_GET['edit_id']))
//لو الرابط فيه edit_id، يعني المستخدم ضغط Edit
{
    $edit_id = $_GET['edit_id'];
    //خزن رقم الكتاب اللي جاي من الرابط

    foreach($books as $book){
    //لف على كل الكتب كتاب كتاب
        if($book['id'] == $edit_id){
        //لو رقم الكتاب يساوي رقم الكتاب اللي بدنا نعدله
            $edit = true;
            //خلي وضع التعديل شغال
            $title = $book['title'];
            //حط عنوان الكتاب في متغير title عشان يظهر في الفورم
            $author = $book['author'];
            //حط اسم المؤلف في الفورم
            $genre = $book['genre'];
            //حط النوع في الفورم
            $year = $book['year'];
            //حط السنة في الفورم
            $pages = $book['pages'];
            //وضع عدد الصفحات في الفورم
        }
    }
}


if(isset($_POST['action']) && $_POST['action'] == "delete")
//لو الفورم انرسل وفيه action تساوي delete، يعني المستخدم ضغط حذف
{
    $delete_id = $_POST['delete_id'];
    //خذ رقم الكتاب اللي بدنا نحذفه
    $newBooks = array();
    //اعمل مصفوفة جديدة فاضية عشان نحط فيها الكتب اللي مش محذوفة
    foreach($books as $book)
    //لف على كل الكتب
    {
        if($book['id'] != $delete_id){
        //لو هذا الكتاب مش هو المطلوب حذفه
            $newBooks[] = $book;
            //ضيفه للمصفوفة الجديدة
        }
    }
    $_SESSION['books'] = $newBooks;
    //خزن الكتب الجديدة بعد الحذف في السيشن
    $_SESSION['message'] = "Book deleted";
    //خزن رسالة إنه الكتاب انحذف
    header("Location: index.php");
    //رجع المستخدم لنفس الصفحة
    exit;
    //وقف تنفيذ الكود بعد التحويل
}


if(isset($_POST['action']) && $_POST['action'] == "save"){
// لو الفورم انرسل وفيه action تساوي save، يعني إضافة أو تعديل
    if(isset($_POST['edit_id'])){
    //لو في edit_id داخل الفورم، معناها إحنا بنعدل كتاب
        $edit = true;
        //شغل وضع التعديل
        $edit_id = $_POST['edit_id'];
        // خزن رقم الكتاب اللي بدنا نعدله
    }
    if(isset($_POST['title'])) $title = sanitizeString($_POST['title']);
   /// ////لو العنوان موجود نظف وخزنه في title
    if(isset($_POST['author'])) $author = sanitizeString($_POST['author']);
    ////// لو المؤلف موجود نظفه وخزنه في author
    if(isset($_POST['genre'])) $genre = sanitizeString($_POST['genre']);
    ////    لو النوع موجود، نظفه وخزنه في genre
    if(isset($_POST['year'])) $year = sanitizeString($_POST['year']);
    ///لو السنة موجودة، نظفها وخزنها في year
    if(isset($_POST['pages'])) $pages = sanitizeString($_POST['pages']);
    /////لو الصفحات موجودة، نظفها وخزنها في pages







    if($title == "")
    //لو العنوان فاضي
    {
        $titleErr = "Title is required";
        //حط رسالة خطأ إنه العنوان مطلوب
    }
    elseif(strlen($title) < 3)
    //لو العنوان أقل من 3 حروف
    {
        $titleErr = "Title is short";
        //   حط رسالة خطأ إنه العنوان قصير  
    }


    if($author == ""){
    //لو المؤلف فاضي
    
        $authorErr = "Author is required";
    //حط رسالة خطأ إنه المؤلف مطلوب
    }
    else
    //لو المؤلف مش فاضي
    {
        $words = explode(" ", $author);
        // قسم اسم المؤلف لكلمات حسب الفراغ
        $countWords = 0;
        // عداد للكلمات، بالبداية صفر
        foreach($words as $word){
        // لف على كل كلمة
            if(trim($word) != ""){
            //لو الكلمة مش فاضية
        
                $countWords++;
                //زود عدد الكلمات واحد
            }
        }

        if($countWords < 2){
        //لو عدد الكلمات أقل من كلمتين
        
           $authorErr = "Author must be two words";
            // حط رسالة خطأ إنه اسم المؤلف لازم يكون كلمتين
        }
    }


if($genre == ""){
    //لو النوع فاضي
    
$genreErr = "Genre is required";
        // حط رسالة خطأ إنه النوع مطلوب
}
else
    //لو النوع مش فاضي
{
$found = false;
        //متغير عشان نعرف هل النوع موجود في القائمة ولا لا

        foreach($genres as $g){
        // لف على الأنواع المسموحة
        
            if($genre == $g){
            //لو النوع اللي اختاره المستخدم موجود في القائمة
            
                $found = true;
                // خلي found تساوي true
            }
        }

        if($found == false){
        // لو النوع مش موجود في القائمة
        
            $genreErr = "Wrong genre";
            //حط رسالة خطأ إنه النوع غلط
        }
    }


if($year == ""){
    //لو السنة فاضية
    
$yearErr = "Year is required";
//حط رسالة خطأ إنه السنة مطلوبة
}
elseif(!is_numeric($year)){
//لو السنة مش رقم
    
$yearErr = "Year must be number";
// حط رسالة خطأ إنه السنة لازم تكون رقم
}
elseif(strlen($year) != 4)
// لو السنة مش 4 خانات
{
$yearErr = "Year must be 4 numbers";
// حط رسالة خطأ إنه السنة لازم تكون 4 أرقام
    
}elseif($year < 1000 || $year > date("Y")){
//لو السنة أقل من 1000 أو أكبر من السنة الحالية
    
$yearErr = "Wrong year";
// حط رسالة خطأ إنه السنة غلط
}


if($pages == ""){
// لو الصفحات فاضية
    
$pagesErr = "Pages is required";
//حط رسالة خطأ إنه الصفحات مطلوبة
    
}elseif(!is_numeric($pages))
// لو الصفحات مش رقم
{
    $pagesErr = "Pages must be number";
// حط رسالة خطأ إنه الصفحات لازم تكون رقم
}
elseif($pages <= 0)
// لو الصفحات صفر أو أقل
{
$pagesErr = "Pages must be more than zero";
        // حط رسالة خطأ إنه الصفحات لازم تكون أكبر من صفر
    }


if($titleErr == "" && $authorErr == "" && $genreErr == "" && $yearErr == "" && $pagesErr == ""){
    //لو كل رسائل الأخطاء فاضية، يعني البيانات سليمة
    
    if($edit == true){
    // لو إحنا في وضع تعديل
    
     for($i = 0; $i < count($books); $i++){
            // لف على الكتب باستخدام for
            
        if($books[$i]['id'] == $edit_id){
        // لو لقينا الكتاب اللي رقمه يساوي رقم التعديل
        
          $books[$i]['title'] = $title;
            // عدل عنوان الكتاب

            $books[$i]['author'] = $author;
            // عدل اسم المؤلف

            $books[$i]['genre'] = $genre;
            // عدل النوع

            $books[$i]['year'] = $year;
            // عدل السنة

            $books[$i]['pages'] = $pages;
                //عدل الصفحات
            }
            }

        $_SESSION['message'] = "Book updated";
            //خزن رسالة إنه الكتاب اتعدل
        }else
        // لو مش تعديل، يعني إضافة كتاب جديد
        {
            $max = 0;
            //متغير عشان نعرف أكبر id موجود

            foreach($books as $book)   {  
            //لف على الكتب
            
                if($book['id'] > $max) {
                //لو رقم هذا الكتاب أكبر من max
                
                    $max = $book['id'];
                    // خزن الرقم الأكبر
}}

            $books[] = array("id"=>$max + 1,"title"=>$title,"author"=>$author,"genre"=>$genre,"year"=>$year,"pages"=>$pages);
            // ضيف كتاب جديد للمصفوفة، والرقم يكون أكبر id + 1

            $_SESSION['message'] = "Book added";
            // خزن رسالة إنه الكتاب انضاف
}

        $_SESSION['books'] = $books;
        //خزن الكتب بعد الإضافة أو التعديل في السيشن

        header("Location: index.php");
        // رجع المستخدم للصفحة الرئيسية

        exit;
    }
}


$search = "";
// متغير البحث، بالبداية فاضي

if(isset($_GET['search'])){
//لو المستخدم كتب كلمة بحث في الرابط

    $search = sanitizeString($_GET['search']);
    //نظف كلمة البحث وخزنها
}

$showBooks = $books;
//بالبداية خلي الكتب اللي بدها تظهر هي كل الكتب

if($search != ""){ 
//لو البحث مش فاضي

    $showBooks = array();
    //فضي مصفوفة العرض عشان نحط نتائج البحث بس

    foreach($books as $book){
    //لف على الكتب
    
        if(strpos($book['title'], $search) !== false || strpos($book['author'], $search) !== false) {
        //لو كلمة البحث موجودة في العنوان أو المؤلف
        
            $showBooks[] = $book;
            //ضيف الكتاب لنتائج البحث
        }
    }
}
?>

<html>
<head>
<title>Personal Book Library</title>
<style>
body
{
    font-family:Arial;background:#eee
}
.container
{
    width:90%;margin:auto;background:white;padding:20px
}
input,select
{
    padding:7px;margin:5px;width:90%
}
.error
{
    color:red
}
.msg{
    background:#ccffcc;padding:10px;margin:10px
}
table{
    width:100%;border-collapse:collapse
}
td,th{
    border:1px solid #e40687;padding:7px;text-align:center
}
th{
    background:#333;color:white
}
.btn
{
    background:#333;color:white;padding:7px;text-decoration:none;border:0
}
.del
{
    background:darkred;color:white;border:0;padding:7px
}

</style>
</head>
<body>

<div class="container">

<h2>Personal Book Library</h2>

<?php
//هون رجعنا نفتح PHP داخل HTML

if($message != "")
//لو في رسالة
{
    echo "<div class='msg'>$message</div>";
    //اطبع الرسالة داخل div
}
?>

<?php
// هون PHP ثاني عشان نحدد عنوان الفورم

if($edit == true)
// لو وضع التعديل شغال
{
    echo "<h3>Edit Book</h3>";
    // اطبع Edit Book
}
else
//لو مش تعديل
{
    echo "<h3>Add Book</h3>";
    //اطبع Add Book
}
?>

<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF'])  ?>" method="post" >



<input type="hidden" name="action" value="save">

<?php
if($edit == true)
//لو في وضع تعديل
{
    echo "<input type='hidden' name='edit_id' value='$edit_id'>";
    //اطبع input مخفي فيه رقم الكتاب عشان نعرف نعدل أي كتاب
}
?>

Title<br>
<input type="text" name="title" value="<?php echo $title; ?>">
<br>
<span class="error"><?php echo $titleErr;?></span>
<br>
Author<br>
<input type="text" name="author" value="<?php echo $author; ?>">
<br>
<span class="error"><?php echo $authorErr;?></span>
<br>
Genre<br>
<select name="genre">
<option value="">Choose genre</option>

<?php
foreach($genres as $g){
// لف على كل نوع من الأنواع
    if($genre == $g){
    // لو اخترنا النوع الحالي 
    
        echo "<option value='$g' selected>$g</option>";
        //اطبعه ومعه selected عشان يظهر مختار
    }else
    //لو مش هو المختار
    {
        echo "<option value='$g'>$g</option>";
        // اطبعه عادي
    }
}
?>

</select><br>
<span class="error"><?php echo $genreErr; ?></span>
<br>

Year<br>
<input type="text" name="year" value="<?php echo $year; ?>">
<br>
<span class="error"><?php echo $yearErr; ?></span>
<br>

Pages<br>
<input type="text" name="pages" value="<?php echo $pages; ?>">
<br>
<span class="error"><?php echo $pagesErr; ?></span>
<br>

<?php
if($edit == true){
//لو وضع التعديل شغال

    echo "<input type='submit' value='Update Book'>";
    //اطبع زر Update

    echo " <a class='btn' href='index.php'>Cancel</a>";
    //اطبع زر Cancel يرجع للصفحة بدون تعديل
}
else{
//لو مش وضع تعديل
    echo "<input type='submit' value='Add Book'>";
    // اطبع زر Add Book
}
?>

</form>

<hr>

<form  action="echo htmlspecialchars($_SERVER['PHP_SELF'])"  method="get" >
<input type="text" name="search" value="<?php echo $search; ?>" placeholder="Search">
<!--  بنطبع كلمة البحث داخل input -->
<input type="submit" value="Search">
<a class="btn" href="index.php">Reset</a>
</form>

<table>
<tr>
<th>ID</th>
<th>Title</th>
<th>Author</th>
<th>Genre</th>
<th>Year</th>
<th>Pages</th>
<th>Actions</th>
</tr>

<?php
if(count($showBooks) == 0){
//لو عدد الكتب اللي بدها تظهر صفر
    echo "<tr><td colspan='7'>No books found</td></tr>";
// اطبع صف يقول ما في كتب
}
else
//    لو في كتب
{
foreach($showBooks as $book){
//     لف على الكتب اللي بدها تظهر
echo "<tr>";
echo "<td>" . $book['id'] . "</td>";
echo "<td>" . $book['title'] . "</td>";
echo "<td>" . $book['author'] . "</td>";
echo "<td>" . $book['genre'] . "</td>";
echo "<td>" . $book['year'] . "</td>";
echo "<td>" . $book['pages'] . "</td>";
echo "<td>";
echo "<a class='btn' href='index.php?edit_id=" . $book['id'] . "'>Edit</a> ";
echo "<form method='post' action='index.php' style='display:inline'>";
echo "<input type='hidden' name='action' value='delete'>";
echo "<input type='hidden' name='delete_id' value='" . $book['id'] . "'>";
echo "<input type='submit' class='del' value='Delete'>";
echo "</form>";
echo "</td>";
        echo "</tr>";
    }
}
?>
</table>
</div>
</body>
</html>