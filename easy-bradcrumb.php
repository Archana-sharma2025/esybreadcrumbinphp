<?php 
$urlname = $_SERVER["REQUEST_URI"];
$urlurl = explode("/",$urlname);
$cnturl = count($urlurl);
$finalpagename_q = $urlurl[$cnturl-1];
$arr_of_qs = explode("?",$finalpagename_q);
$finalpagename = $arr_of_qs[0];
$finalpagename1 = $arr_of_qs[1];
 // start breadcum heading 
if($finalpagename=="mission.php")
{
    $module = " About Us ";
	$headingname = "Mission";
}  
else if($finalpagename=="gallery.php")
{
	$module = " Gallery";
	$headingname = "Image Gallery";
} 
else if($finalpagename=="gallery1.php")
{
	$module = " Gallery";
	$headingname = "Image Gallery";
} 
else if($finalpagename=="galleryhead.php")
{
	$module = " Gallery";
	$headingname = "Image Gallery";
} 
else if($finalpagename=="committee.php")
{	
	/*$arr_of_qs1 = explode("=",$finalpagename1); 
	$arr_sts = $arr_of_qs1[1]; 
	$arr_sts1 = $arr_of_qs1[0];	
	$headingname = $cmn->getvalfield($con,"commitee","heading","commitee_id='$arr_sts'");*/
	$module = " Academics ";
	$headingname = "Committee";
}

else if($finalpagename=="learning.php")
{	
	$arr_of_qs1 = explode("=",$finalpagename1); 
	$arr_sts = $arr_of_qs1[1]; 
	$arr_sts1 = $arr_of_qs1[0];	
	$headingname = $cmn->getvalfield($con,"learning","heading","learning_id='$arr_sts'");
	$module = " Learning ";
	
}  

else if($finalpagename=="mgmt.php")
{	
	$arr_of_qs1 = explode("=",$finalpagename1); 
	$arr_sts = $arr_of_qs1[1]; 
	$arr_sts1 = $arr_of_qs1[0];	
	
	//$headingname = $arr_sts;
	
	if($arr_sts == "1")
	{
		$headingname = "Chairperson";
	}
	else if($arr_sts == "2")
	{
		$headingname = "Director Academics";
	}
	else if($arr_sts == "3")
	{
		$headingname = "Director Infrasructure";
	}
	else if($arr_sts == "4")
	{
		$headingname = "Director Operations";
	}
	else if($arr_sts == "5")
	{
		$headingname = "Principal";
	}
	else if($arr_sts == "6")
	{
		$headingname = "Joint Secretary";
	}
	

	$module = " Management ";
	
}  
else if($finalpagename=="video.php")
{
    $module = " Gallery";
	$headingname = "Video Gallery";
}  
else if($finalpagename=="hallfame.php")
{
	$module = "Gallery";
	$headingname = " Hall Of Fame ";
} 
else if($finalpagename=="student_art.php")
{
	$module = "Gallery";
	$headingname = " Star Students ";
} 

else if($finalpagename=="vishakha.php")
{
	$module = "Project Vishakha";
	$headingname = " Vishakha - Hazards of E waste ";
} 

else if($finalpagename=="fit-india.php")
{
	$module = "Fit India";
	$headingname = "Fit India Certificate ";
} 

else if($finalpagename=="goals.php")
{
	$module = "Sustainable Goals";
	$headingname = "Sustainable Development Goals ";
} 

else if($finalpagename=="media.php")
{
	$module = "Gallery";
	$headingname = " Media Gallery ";
} 
else if($finalpagename=="student_council.php")
{
	$module = "Learning";
	$headingname = " Student Council ";
} 
else if($finalpagename=="contacts.php")
{
	$module = "";
	$headingname = " Contact Us ";
} 
else if($finalpagename=="notice.php")
{
	$module = "";
	$headingname = " Notice ";
} 
else if($finalpagename=="teacher.php")
{
	$module = " Learning ";
	$headingname = " Faculty ";
} 

else if($finalpagename=="career.php")
{
	$module = "";
	$headingname = " Career ";
}

else if($finalpagename=="teacher.php")
{
	$module = " Learning ";
	$headingname = " Faculty ";
} 

else if($finalpagename=="cuny.php")
{
	$module = " Cuny ";
	$headingname = " Cuny Page ";
} 

else if($finalpagename=="beyond_activity.php")
{
	$module = "Beyond Academics";
	$headingname = "Beyond Academics Activity";
}

else if($finalpagename=="board.php")
{
	$module = " About Us ";
	$headingname = " Board of Governors ";
} 
else if($finalpagename=="philosophy.php")
{
	$module = " Campus ";
	$headingname = " Philosophy ";
} 
else if($finalpagename=="vacancy.php")
{
	$module = " Career ";
	$headingname = " Vacancy ";
} 
else if($finalpagename=="circular.php")
{
	$module = "";
	$headingname = " circular ";
} 
else if($finalpagename=="syllabus.php")
{
	$module = " Academics ";
	$headingname = " Syllabus ";
} 

else if($finalpagename=="calender.php")
{
	$module = " Academics ";
	$headingname = " Calender ";
} 

else if($finalpagename=="admission_pro.php")
{
	$module = " Admission ";
	$headingname = " Admission Procedure ";
} 

else if($finalpagename=="fee_structure.php")
{
	$module = " Admission ";
	$headingname = " Fees Structure ";
} 

else if($finalpagename=="transport.php")
{
	$module = " Admission ";
	$headingname = " Transport Fees ";
} 

else if($finalpagename=="rules_regulations.php")
{
	$module = " Admission ";
	$headingname = " School Rules &amp; Regulations ";
} 

else if($finalpagename=="booklist.php")
{
	$module = " Admission ";
	$headingname = " Heritage Booklist ";
} 

else if($finalpagename=="uniform.php")
{
	$module = " Admission ";
	$headingname = " Uniform ";
} 

else if($finalpagename=="download.php")
{
	$module = " Academics ";
	$headingname = " Downloads ";
} 

else if($finalpagename=="tc.php")
{
	$module = "";
	$headingname = " Transfer Certificate (T.C.) ";
} 

else if($finalpagename=="about-us.php")
{
	$module = "";
	$headingname = " About Us ";
}
else if($finalpagename=="cbseaffilation.php")
{
	$module = " CBSE Affiliation";
	$headingname = " CBSE AFFILIATION INFORMATION ";
} 

else if($finalpagename=="cbsedetails.php")
{
	$module = " CBSE Details";
	$headingname = " CBSE DETAILS ";
} 

else if($finalpagename=="cbse.php")
{
	$module = " CBSE Details";
	$headingname = " CBSE DETAILS ";
} 

else if($finalpagename=="onlinefee.php")
{
	$module = " Online Fee Payment";
	$headingname = " Online Payment ";
} 

else if($finalpagename=="tiranga_reg.php")
{
	$module = " Har Ghar Tiranga";
	$headingname = "Har Ghar Tiranga Campaign ";
} 

else if($finalpagename=="har_ghar_tiranga.php")
{
	$module = " Har Ghar Tiranga";
	$headingname = "Har Ghar Tiranga Campaign ";
} 
    
	else if($finalpagename=="registration.php")
{
	$module = " Admission ";
	$headingname = " Registration Form";
}            
	else if($finalpagename=="olabs.php")
{
	$module = " Learning ";
	$headingname = "OLABS";
}else if($finalpagename=="onlinefeepayment.php")
{
	$module = " Fee Payment ";
	$headingname = "Online Fee Payment";
}else if($finalpagename=="response.php")
{
	$module = " Fee Payment ";
	$headingname = "Online Fee Payment Reponse";
}
else if($finalpagename=="balvatika.php")
{
	$module = "";
	$headingname = " Welcome to Bal Vatika ";
}
else if($finalpagename=="preparatory.php")
{
	$module = "";
	$headingname = " Welcome to Preparatory Stage ";
}
else if($finalpagename=="middle.php")
{
	$module = "";
	$headingname = " Welcome to Middle Stage ";
}
else if($finalpagename=="secondary.php")
{
	$module = "";
	$headingname = " Welcome to Secondary Stage ";
}
else if($finalpagename=="sports.php")
{
	$module = "";
	$headingname = " Sports ";
}


else if($finalpagename=="academy.php")
{
	$module = "";
	$headingname = " Heritage Academy ";
}
else if($finalpagename=="clubs.php")
{
	$module = "";
	$headingname = " Clubs ";
}
else if($finalpagename=="health.php")
{
	$module = "";
	$headingname = " Health Checkup and PTM ";
}
else if($finalpagename=="celebration.php")
{
	$module = "";
	$headingname = " Celebrations ";
}
else if($finalpagename=="counseling.php")
{
	$module = "";
	$headingname = " Career Counseling ";
}
else if($finalpagename=="gallery.php?menu_type=2.php")
{
	$module = "";
	$headingname = " Fit India ";
}
else if($finalpagename=="sports.php")
{
	$module = "";
	$headingname = " Sports ";
}
else if($finalpagename=="sports.php")
{
	$module = "";
	$headingname = " Sports ";
}
?>  
  
  	<header class="header-two">
    
 <div class="header-top " style="background-color:#3368c6 !important; padding-top:5px; padding-bottom:1px; font-size:14px; text-decoration:none;">
  			<div class="container">
  			    <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 text-center">
                        <ul class="left">
             
              <li>
<a href="https://www.facebook.com/Heritage-International-Public-School-804894682880442/" target="_blank" style="text-decoration:none; color:white !important;"><span><i class="fa fa-facebook" aria-hidden="true"></i></span>Facebook</a></li>

<!--<li><a href="http://heritageschooldurg.blogspot.com/" target="_blank"><img src="images/blogger-icon.png" />&nbsp;<font style="color: white; text-decoration: none;">Blog</font></a></li>-->

<li><a href="https://heritage-school-durg.tumblr.com/" target="_blank"><img src="images/blogger-icon.png" />&nbsp;<font style="color: white; text-decoration: none;">Blog</font></a></li>
<li><a href="https://api.whatsapp.com/send?phone=917566660475" target="_blank" title="Send a Whatsapp Message" style="color:#ffed00; font-weight:bold"><i class="fa fa-whatsapp" aria-hidden="true"></i> +91-7566660475</a></li>
<!--<li class="mobhide"><span><i class="fa fa-pencil-square-o" aria-hidden="true"></i></span><a href="registration.php" style="text-decoration:none; color:white !important;"> Registration For IX OR XI </a></li>-->
 </li>
	  			</ul>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 mobhide">
                        <marquee class="" behavior="scroll" onmouseover="this.stop();" width="" onmouseout="this.start();" class="call_t" style="color:white;">
			    NURTURING STUDENTS FOR A GLOBAL PERSPECTIVE OUR MOTO : ' TAMSOMA JYOTIR GAMAY' Lead us from darkness to light.
</marquee>
                    </div>
                </div>
  				
  			</div>
  		</div>
        
  		<div class="header-top mobhide">
  			<div class="container">
  				<div class="row">
            <div class="col-md-2">
              <a class="logo" href="index.php"><img src="images/logo.png" alt="logo" class="img-responsive"> </a>
            </div>
            <div class="col-md-8">
<!--<div class="clip-text clip-text_fourteen clip-text--cover" style="font-family:playfair-extrabolditalic;">Heritage International Public School</div>-->
  <h2 style="font-family:playfair-extrabold; font-size:48px; padding-top: 15px; color:#003b59;">Heritage International Public School</h2>
            </div>
            <div class="col-md-2">
              <a href="#"><img src="images/cbse.png" alt="cbselogo" class="img-responsive" style="float:right;"  /></a>
            </div>
          </div><!-- row -->
  			</div><!-- container -->
  		</div><!-- header top -->
  		
        <div class="main-menu">
          <nav class="navbar ">
            <div class="container">
              <!-- Brand and toggle get grouped for better mobile display -->
              <div class="navbar-header">
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
                  <span class="sr-only">Toggle navigation</span>
                  <span class="icon-bar"></span>
                  <span class="icon-bar"></span>
                  <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="index.php"><img src="images/logo.png" alt="logo" class="img-responsive"> </a>
 <div class="headername" align="left"><center><img src="images/heritage-title.png" title="Heritage International Public School" class="img-responsive"></center></div>
              </div>

              <!-- Collect the nav links, forms, and other content for toggling -->
              <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                <ul class="nav navbar-nav">
                    
   <li class="<?php if($finalpagename=="index.php") { echo "activemenu"; } ?>" ><a href="index.php" style="padding-left:18px;" >Home</a></li>

                  <li class="dropdown <?php if($finalpagename=="mission.php" || $finalpagename=="board.php" || $finalpagename=="philosophy.php") { echo "activemenu"; } ?>">
                  <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">About us <span class="caret"></span></a>
                    <ul class="dropdown-menu">
                      <li><a href="mission.php">Mission</a></li>
                      <li><a href="board.php">Board of Governors</a></li>
                      
                   <li  class="dropdown <?php if($finalpagename=="mgmt.php") { echo "activemenu"; } ?> ">
   <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Management&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
   <i class="fa fa-angle-double-right" aria-hidden="true"></i></a>
                    <ul class="dropdown-menu">
                       <li><a href="mgmt.php?mid=1">Chairperson</a></li>
                       <li><a href="mgmt.php?mid=2">Director Academics</a></li>
                       <li><a href="mgmt.php?mid=3">Director Infrasructure</a></li>
                       <li><a href="mgmt.php?mid=4">Director Operations</a></li>
                       <li><a href="mgmt.php?mid=5">Principal</a></li>
                       <li><a href="mgmt.php?mid=6">Joint Secretary</a></li>
                    </ul>
                  </li>
                                
                      <li><a href="philosophy.php">Design Philosophy</a></li>
                     </ul>
                  </li>

                  <li class="dropdown <?php if($finalpagename=="balvatika.php" || $finalpagename=="preparatory.php" || $finalpagename=="middle.php" || $finalpagename=="secondary.php") { echo "activemenu"; } ?> ">
<a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Academic
<span class="caret"></span></a>
                    <ul class="dropdown-menu">
                      <li><a href="balvatika.php">Balvatika</a></li>
                     <li><a href="preparatory.php">Preparatory Stage</a></li>
                     <li><a href="middle.php">Middle Stage</a></li>
                     <li><a href="secondary.php">Secondary Stage</a></li>
                    </ul>
                  </li>
                 
                  <li class="dropdown <?php if($finalpagename=="student_art.php" || $finalpagename=="hallfame.php"  || $finalpagename=="gallery.php"  || $finalpagename=="video.php"  || $finalpagename=="media.php") { echo "activemenu"; } ?>">
   <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Gallery <span class="caret"></span></a>
                    <ul class="dropdown-menu">
                     <li><a href="hallfame.php">Hall of Fame</a></li>
                      <li><a href="galleryhead.php">Image Gallery</a></li>
					  <li><a href="video.php?menu_type=1">Video Gallery</a></li>
                      <li><a href="media.php?menu_type=1">Media Gallery</a></li>
                    </ul>
                  </li>
                 
                  <li class="dropdown <?php if($finalpagename=="calender.php" || $finalpagename=="syllabus.php"  || $finalpagename=="download.php" ) { echo "activemenu"; } ?> ">
<a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
Admission
                  <span class="caret"></span></a>
                    <ul class="dropdown-menu">
                     <li><a href="admission_pro.php">Admission Procedure</a></li>
                     <!-- <li><a href="registration.php">Registration For IX / XI</a></li>
                     <li><a href="calender.php">School Calendar</a></li>-->
                     <li><a href="fee_structure.php">Fees Structure</a></li>
                        <li><a href="transport.php">Transport Fees</a></li>
                         <li><a href="rules_regulations.php">School Rules</a></li>
                         
                     <?php
					        
                       $sqlbook  = "select * from  booklist where status=1 order by booklist_id desc limit 0,1 ";
			           $databook = mysqli_query($con,$sqlbook);
			           $contbook = mysqli_num_rows($databook);
					   
					   if($contbook !=0)
					   {
				         $rowbook  = mysqli_fetch_array($databook);
				         $bookfile = $rowbook['file']; 
						 
						 if($bookfile!='0' && $bookfile!="")
						 {
					 ?>
                      <li><a href="booklist.php">Booklist</a></li>
					   <?php } ?>
					   <?php } else { ?>
						<li><a href="#">Book List</a></li>
					   <?php } ?>
                      <!--<li><a href="syllabus.php">Syllabus</a></li>-->
                      <li><a href="uniform.php">Uniform</a></li>
                      <li><a href="https://heritageschools.org/uploaded/downloadfile/ps17243133803723.pdf" target="_blank">Brochure</a></li>
                      <?php
                       /*$sqlcomm  = "select * from commitee where status=1 order by order_by";
			           $datacomm = mysqli_query($con,$sqlcomm);
			           $contcomm = mysqli_num_rows($datacomm);
				       while($rowcomm = mysqli_fetch_array($datacomm))
				       {
					      
                   ?> 
                   <li><a href="committee.php?commitee_id=<?php echo $rowcomm['commitee_id']; ?>"><?php echo $rowcomm['heading']; ?></a></li>
				  <?php }*/ ?> 
                      
                    </ul>
                  </li>
                   
                  <!--<li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Download<span class="caret"></span></a>
                    <ul class="dropdown-menu">
                    <?php
					 $sqlhead1 = "select * from downloadfile where status=1 order by download_id desc ";
					 $reshead1 = mysqli_query($con,$sqlhead1);
					 while($rowhead1 = mysqli_fetch_array($reshead1))
					 {
                  ?>
    <li><a href="uploaded/downloadfile/<?php echo $rowhead1['file']; ?>" target="_blank"><?php echo $rowhead1['heading']; ?></a></li>
                  <?php } ?>
                    </ul>
                  </li>-->
                  <!--<li><a href="#">Download</a></li>-->
                 
                 <!--<li> <a href="https://heritage-school-durg.tumblr.com/" target="_blank" style="color:#FFF !important;">Blog</a></li>
                <li class="<?php if($finalpagename=="onlinefee.php") { echo "activemenu"; } ?>"><a href="onlinefee.php" >Online Fee</a></li>-->
                
                 <li><a href="#" style="color:#FFF !important;">School Info <span class="caret"></span></a>
                    <ul class="dropdown-menu">
                      <li class="<?php if($finalpagename=="cbse.php") { echo "activemenu"; } ?>"><a href="cbse.php" >School Information</a></li>
					   <li class="<?php if($finalpagename=="tc.php") { echo "activemenu"; } ?>"><a href="tc.php" >Transfer Certificate</a></li>
            <!--<li class="<?php if($finalpagename=="circular.php") { echo "activemenu"; } ?>"><a href="circular.php">Notice Board</a></li>-->
             <li><a href="mandatory-disclosure.pdf" target="_blank">Mandatory Disclosure</a></li>
             <li><a href="teacher.php">Faculty</a></li>
             <li><a href="committee.php">Committee</a></li>
                    </ul>
                  </li>
                 
                <li class="dropdown <?php if($finalpagename=="mission.php" || $finalpagename=="board.php" || $finalpagename=="philosophy.php") { echo "activemenu"; } ?>">
 <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Beyond Academics <span class="caret"></span></a>
                    <ul class="dropdown-menu">
                       <li><a href="student_council.php">Student Council</a></li>
                        <li><a href="sports.php">Sports</a></li>
                        <li><a href="academy.php">Heritage Academy</a></li>
                        <li><a href="clubs.php">Club</a></li>
                        <li><a href="health.php">Health Checkup and PTM</a></li>
                        <li><a href="celebration.php">Celebrations</a></li>
                        <li><a href="counseling.php">Career Counseling</a></li>
                      <li><a href="vishakha.php">Vishakha - Spreading Smile</a></li>
                     
                     </ul>
                  </li>
                  
                  <li class="dropdown <?php if($finalpagename=="mission.php" || $finalpagename=="board.php" || $finalpagename=="philosophy.php") { echo "activemenu"; } ?>">
 <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Outreach<span class="caret"></span></a>
                    <ul class="dropdown-menu">
                      <li><a href="cuny.php">COLLABORATION WITH BRONX COMMUNITY COLLEGE, NEWYORK</a></li>  
                      <li><a href="goals.php">Sustainable Development</a></li>
                      <li><a href="gallery.php?menu_type=2">Fit India</a></li>
                      <li><a href="isa.php">ISA - BRITISH COUNCIL 2016-2019</a></li>
                      <li><a href="reef.php">SAVE THE GREAT BARRIER REEF</a></li>
                     </ul>
                  </li>
                  
                   <li class="dropdown <?php if($finalpagename=="vacancy.php" || $finalpagename=="career.php") { echo "activemenu"; } ?>">
   <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Career <span class="caret"></span></a>
                    <ul class="dropdown-menu">
                    <li><a href="vacancy.php">Vacancy</a></li> 
                      <li><a href="career.php">Send Resume</a></li>
					 </ul>
                  </li>
                  
        <!--   <li class="<?php if($finalpagename=="career.php") { echo "activemenu"; } ?>" ><a href="career.php" >Career</a></li>-->
                 <li class="<?php if($finalpagename=="contacts.php") { echo "activemenu"; } ?>"> <a href="contacts.php">Contacts</a></li>
                   
                  
                </ul>
           
  			    </div><!-- /.navbar-collapse -->
  			  </div><!-- /.container -->
  			</nav>
  		</div><!-- main menu -->
  	</header>
  	<!-- header End here -->