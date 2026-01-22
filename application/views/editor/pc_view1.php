





<!DOCTYPE html>
<html>

<!--<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
-->





<style>

	.tab li  {
         margin:4px;
		float:left;
		background-color:#3f6967;
		color:#fff;
		margin-right:10px;
		cursor:pointer;
		padding:5px;
		text-align:center;
		border-radius:4px;
		<!--box-shadow: rgba(149, 157, 165, 0.1) 0px 4px 5px;-->
		
	}
	
	.tab , li , img  {
		cursor:pointer;
	}
	
	
	
	.btn1 {
  border: none;
  outline: none;
  padding: 5px 8px;
  background:none;
  cursor: pointer;
  color:#fff;
  font-size: 18px;
}

.active, .btn1:hover {
  background-color: #fff;
  color: #000;
}




.full_row {
	border:2px solid #fff; background-color:#40403b;  padding:8px; 
}
.row_txt {
	 padding:2px; color:#fff; font-size:14px; padding-right:5px; border-radius:2px;
}

.td_col{
	  padding:10px 0px; 
}



.area_hover {
	min-height:90px; 
	
	
}

.area_hover_select {
	min-height:100px;
	
  box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.03), 0 6px 20px 0 #f5d742;
	
}



.zoomimg:hover {

transform: scale(1.2); }


.click {
	background-color:#fff4ba;
}

[contenteditable]:focus {
    outline: 1px solid orange;
	background-color:#fff4ba;
}

::-webkit-scrollbar {
  width: 1px;
  height:4px;

}


::-webkit-scrollbar-track {
}
 

::-webkit-scrollbar-thumb {

  background: #bbbdbb; 
}


::-webkit-scrollbar-thumb:hover {
}




#photo {
	margin:5px;
box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);

}

<!--
 -webkit-touch-callout: none;
    -webkit-user-select: none;
    -khtml-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
	-->
	
	
	
body {
	
	
	
	margin:0px; 
	padding:0px;
}
#sa input {
		padding:4px;
	}
	
	
	 .radio-button2 input[type="radio"] {
        display: none;
      }      
      

      .radio-button2 input[type="radio"]:checked+img {
        border: 3px solid #000;
      }





	
  .radio-button input[type="radio"] {
        display: none;
		
      }      
      .radio-button label {
		  color:#000;
        font-size: 18px;
        cursor: pointer;
      }  

      .radio-button input[type="radio"]:checked+label {
		  color:#c92c0c;
      }


body {
   
  font-family: "Lato", sans-serif;
}



.sidenav .closebtn {
  position: absolute;
  top: 0;
  right: 0px;
  font-size: 36px;
  margin-left: 0px;
}


 .x2{
        transform: scale(4,4);
    }

.sidenav {
 
  height: 100%;
  width: 100%;
  position: fixed;
  z-index: 9;
  top: 0;
  right: 0;
  background-color: rgba(244,244,244);
  overflow-x: hidden;
 transition: 0.1s;
  text-align:center;
}

.shutter_popup {

  position: absolute;
  z-index: 9;
  top: 0;
  right: 0;
  background-color: rgba(244,244,244);
  overflow-x: hidden;
 transition: 0.1s;
  text-align:center;
}



.shutter_popup_bottom {

  position: absolute;
  z-index: 9;
  bottom: 0;
  right: 0;
  background-color: rgba(244,244,244);
  overflow-x: hidden;
 transition: 0.1s;
  text-align:center;
}

 .editing_tab{
	  -webkit-touch-callout: none;
    -webkit-user-select: none;
    -khtml-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
 }

.sidenav a {
  padding: 8px 8px 8px 32px;
  text-decoration: none;
  font-size: 25px;
  color: #818181;
  transition: 0.3s;

}

.sidenav a:hover{
  color: #f1f1f1;
}

.sidenav .closebtn {
  position: absolute;
  top: 0;
  right: 25px;
  font-size: 36px;
  margin-left: 50px;
}


.sd {
  display: flex;
  justify-content: center;
  align-items: center;
  text-align:center;
}

.head {
	color:#000;
	background-color:#876f0c;
box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);
}
.head td {
	
}
.head .label {
	display:block;
	padding:5px;
	cursor:pointer;
}


.zoom-in-out-box {
	margin-bottom:5px;
	  animation: spin 10s linear infinite;

  animation: zoom-in-zoom-out 0.8s ease 6;
}

@keyframes zoom-in-zoom-out {
  0% {
    transform: scale(1, 1);
  }
  50% {
    transform: scale(1.2, 1.2);
  }
  100% {
    transform: scale(1, 1);
  }
}
.adv:active {
						background-color:#999;
					}

		
			
			
			
			
.tabContainer{
    width: 100%;
  
}
.tabContainer .buttonContainer{
  width:100%;
}



.tab_scroll {
	overflow:auto;
  width:100%;
	
	
}
.tab_scroll table td {
	white-space: nowrap;
}


.tabContainer .buttonContainer button{
    
  
    border:none;
   
}


.tabContainer .buttonContainer button:hover{
}
.tabContainer .tabPanel{
  
  padding-top:5px;
   
    text-align: left;
  
    box-sizing: border-box;
    font-family: sans-serif;
    
    display: none;
}






















			
.tabContainer1{
    width: 100%;
  
}
.tabContainer1 .buttonContainer1{
  width:100%;
}



.tab_scroll1 {
	overflow:auto;
  width:100%;
	
	
}
.tab_scroll1 table td {
	white-space: nowrap;
}


.tabContainer1 .buttonContainer1 button{
    
  
    font-weight:bold;

}


.tabContainer1 .buttonContainer1 button:hover{
}
.tabContainer1 .tabPanel1{
  
  padding-top:5px; 
   
    text-align: left;
  
    box-sizing: border-box;
    font-family: sans-serif;
    
    display: none;
}











			
.tabContainerf{
    width: 100%;
  
}
.tabContainerf .buttonContainerf{
  width:100%;
}



.tab_scrollf {
	overflow:auto;
  width:100%;
	
	
}
.tab_scrollf table td {
	white-space: nowrap;
}


.tabContainerf .buttonContainerf button{
    
  border:none;
  
}


.tabContainerf .buttonContainerf button:hover{
 }
.tabContainerf .tabPanelf{
  
  padding-top:5px; 
   
    text-align: left;
  
    box-sizing: border-box;
    font-family: sans-serif;
    
    display: none;
}





















.tabContainerf2{
    width: 100%;
  
}
.tabContainerf2 .buttonContainerf2{
  width:100%;
}



.tab_scrollf2 {
	overflow:auto;
  width:100%;
	
	
}
.tab_scrollf2 table td {
	white-space: nowrap;
}


.tabContainerf2 .buttonContainerf2 button{
    
  border:none;
     
}


.tabContainerf2 .buttonContainerf2 button:hover{
 }
.tabContainerf2 .tabPanelf2{
  
  padding-top:5px; 
   
    text-align: left;
  
    box-sizing: border-box;
    font-family: sans-serif;
    
    display: none;
}

























 .col_div:hover{
    background-color: #d7d4d4;
}

[contenteditable]:focus {
    outline: 1px solid orange;
	background-color:#fff4ba;
}


.too_row {
	font-size:14px;
	cursor:pointer;
	text-align:center;
	background-color:#e046ce;
	color:#fff;
}

 .li   {
 
	margin:0px; 
	
	
	width:100%;
	padding:4px;
    background-color:#fff;
   text-align:left;
 box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.03), 0 6px 20px 0 rgba(0, 0, 0, 0.04);
}



.li .list  {
    margin-left:4px;
	padding:5px 10px;
	border:2px solid #b82b0f;
	border-radius:30px; 
	color:#000; 
	line-height:2.0;
	cursor:pointer;
	font-weight:600;
	display:inline;
	
}


.li .list1  {
	padding:0px;
	border:1px solid #000;
    margin-left:4px;
	color:#000; 
	padding:2px 4px; 
	cursor:pointer;
	font-weight:600;
	
	
}



  #watermark
{
	
	pointer-events : none; 
	
 position:absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
 opacity:0.150;
 z-index:2;
 color:000;
}


  .watermark_pre
{
	
	pointer-events : none; 
	width:100%;
 position:absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
 opacity:0.200;
 z-index:2;
 color:000;
}

div.sticky {
  position: -webkit-sticky;
  position: sticky;
  top: 0;
 
  z-index: 999;
  

}
					
</style>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=0.65, shrink-to-fit=no">
  <title>ePaper - 972579375</title>
    <link rel="icon" type="image/" href="<?= base_url('uploads/logo/logo.jpg'); ?>">

  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
 
   <link rel="stylesheet" href="<?= base_url('uploads/css/style.css'); ?>">
<link rel="stylesheet" href="<?= base_url('uploads/css/pla.css'); ?>">
 
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.0.0-rc.5/dist/html2canvas.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  
 
  <script src="https://code.jquery.com/jquery-1.12.4.js"></script>





<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>



</head>








<body  oncontextmenu="return false;"  onwheel="zoomImage(event)"  onload="   Check_y_n(); ">
<div class="sidenav" id="mySidenav" style="width:0px;">
<div style=" width:100%; background-color:#fff;">

  
<div class="row" style="margin:0px;  padding:0px; width:100%;">

<div class="col-lg-12" style=" margin:0px;    padding:4px;">

<div id="load3" style="display:none;">
	 
	</div>
 </div>
	 
</div>

</div>


</div>		




















 



<div style="height:100vh; position:relative;    width:100%; ">
    
	 


<div  id="main_page" style="   ">
<div id="page_2" class="sd" style="width:100%;  height:100%;">
 
</div>

<div id="page_1" style="height:100vh; overflow:hidden; ">
<div class="row" style=" display:none;  margin:0px; padding:0px;">
 
<div class="col-lg-5 " style="   margin:0px; padding:0px; " >
<div style="    " class="">


<div class="sd" style="  width:100%;">
<div style=" ">

<div style=" position:relative; "> 
 <div id="watermark" style="width:100%; text-align:center;"  >
           <img src="<?= base_url('uploads/logo/logo.jpg'); ?>" style="width:95%;"><br>
		 
		 
This watermark will be removed after taking subscripton.
    </div>  
	<div id="load" style="display:block;">
	<center>
	<div style="height:600px; border-radius:10px; background-color:#444; width:500px;" class="sd"> <img src="<?= base_url('uploads/icon/loading.gif'); ?>" style="width:40px; height:40px;"> </div>
	</center>
	</div>
<input style="width:50px; display:none;  text-align:center; " type="text" id="theme_id" readonly>
<input style="width:50px; display:none; text-align:center; " value="1" type="text" id="page_id" readonly>
<input style="width:50px; display:none; text-align:center; " value="" type="text" id="validity" readonly>

   
	</div>


	
	
</div>


	
	
</div>

	<center>
	 
	</center>
	
</div>


	<style>
@media only screen and (max-width: 800px) {

	
	::-webkit-scrollbar {
 width:0px;
  height:0px;

}

}
</style>
	
</div>


<div  class="col-lg-7 "  style="  margin:0px; padding:0px;">

	<div class="" id="txt_area" style="  margin:1px; margin-top:5px; padding:0px;    "> 
				  <div style=" padding:0px; margin:0px; ">
				  
				 <div id="editable_area" >
				    <div class=" row"  style="padding:4px; display:none; background-color:#fff; box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.11);  margin:8px; ">
                

  <div class="col-lg-12"   style="padding:8px; text-align:center;">
  
  <style>
	.tab1 li  {
		float:left;
		text-decoration:none; 
		list-style:none;
		margin-right:10px;
		cursor:pointer;
		text-align:center;
		<!--box-shadow: rgba(149, 157, 165, 0.1) 0px 4px 5px;-->
		
	}
	
#epaper_opt {
	 -webkit-touch-callout: none;
    -webkit-user-select: none;
    -khtml-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
}
	
	</style>









	
                     <ul class="tab1" style="margin:0px; padding:0px;">
					
						
						
						   
  <li id="user_102" for="check_user_102" class="radio-button" style="font-weight:bold; border:1px solid #000; padding:5px; ">
                           <input type="checkbox" value="yes"  onclick="Checkbox2(this.value)"  id="check_user_102" required spellcheck="false">
                           <label for="check_user_102"  style="  cursor:pointer; font-size:15px;" id="auser_102" >Header Text</label>
                           </label>
						   </li>
						   
						 
						 </ul>  
                     
				  </div>


  <div class="col-lg-12 "   style="padding:0px 8px; text-align:left;">
  
  
  





   






















<script>

function SetHeader(page,hd){
	topFunction();
	  $.ajax({
				url:"headers/"+page,
				type:"get",
				data:{head_img:'header_dummy.png' ,
				mb:'9576244038' ,
				email:'chhotu5470india@gmail.com',
				web:'',
				logo:'logo_dummy.png',
				rni:'',
				n_name:''
				},
				success:function(data){
				 $("#"+hd).html(data);	 
				}
			})
	
}





function SetHeader_here(hid){
	topFunction();
	var t = document.getElementById(hid).innerHTML;
	document.getElementById('t_head1').innerHTML = t;
	
	
	
}

</script>


  </div>
									 
			 <div class="col-lg-12" id="user_91" style=" background-color:#fff;  padding:2px; margin:0px; margin-bottom:10px;">
			
									 <span id="auser_91"></span>
								
									 
									 
									 </div>
				   
				   
				   
				   
				   
				   
				   
				  
				   </div>
				
				  </div>
                   <script>
				   
				  
	 function edit_false(){
		 
		 /*
  	for (i=0;i<9999; i++) {
  		var o = gid("txt_"+i);
  		if (o) {
  			o.contentEditable = "false";
  		}
  	}
	*/
  }

 function edit_true(){
	
	/*	for (i=0;i<9999; i++) {
  		var o = gid("txt_"+i);
  		if (o) {
  			o.contentEditable = "true";
  		}
  	}
		 
	*/
	
	
	
  }


				
				   </script>
                      
				  
</div>
				




<!------------------------>

 					  
					  <script>
					  						  
					  function Plusfont(){
						 
						  var id = document.getElementById('c_id').value;
						  var x = document.getElementById(id).style.fontSize;
						  if(x != ""){
						var p = parseFloat(x);
						  }
						  else{
							  var p = 10;
						  }  document.getElementById('fontsize').innerHTML = (p+0.5)/0.5;
					        document.getElementById(id).style.fontSize = p+0.5+'px';
					  }
					  
					  
					  
					  
					  
					  
					  
					  
					    function Plusheight(){
						 
						  var id = document.getElementById('c_id').value;
						  var x = document.getElementById(id).style.lineHeight;
						  if(x != ""){
						var p = parseFloat(x);
						  }
						  else{
							  var p = 1.2;
						  } 
						  var s = parseFloat(p+0.100).toFixed(1);
						  document.getElementById('lineheight').innerHTML = s;
					        document.getElementById(id).style.lineHeight = p+0.100;
					  }
					  
					  
					     function minusheight(){
						 
						  var id = document.getElementById('c_id').value;
						  var x = document.getElementById(id).style.lineHeight;
						  if(x != ""){
						var p = parseFloat(x);
						  }
						  else{
							  var p = 1.2;
						  } 
						  var s = parseFloat(p+0.100).toFixed(1);
						  document.getElementById('lineheight').innerHTML = s;
					        document.getElementById(id).style.lineHeight = p-0.100;
					  }
					  
					  
					  
					  
					   function Minusfont(){
						 
						  var id = document.getElementById('c_id').value;
						  var x = document.getElementById(id).style.fontSize;
  if(x != ""){
						var p = parseFloat(x);
						  }
						  else{
							  var p = 10;
						  }					document.getElementById('fontsize').innerHTML = (p-0.5)/0.5;
						
                          document.getElementById(id).style.fontSize = p-0.5+'px';
					  }
					  
					  
					     function ColChange(c){
											  
										 var id = document.getElementById('c_id').value;
										 
										  document.getElementById(id).style.color = c;
											  
										  }
										  
									
					    function Plusspace(){
						 
						  var id = document.getElementById('c_id').value;
						  var x = document.getElementById(id).style.wordSpacing;
						  if(x != ""){
						var p = parseFloat(x);
						  }
						  else{
							  var p = 0;
						  } 
						  var s = parseFloat(p+0.100).toFixed(1);
						  document.getElementById('word_space').innerHTML = s;
					        document.getElementById(id).style.wordSpacing  = p+0.100+"px";
					  }
					  
					  
					     function minusspace(){
						 
						  var id = document.getElementById('c_id').value;
						  var x = document.getElementById(id).style.wordSpacing;
						  if(x != ""){
						var p = parseFloat(x);
						  }
						  else{
							  var p = 0;
						  } 
						  var s = parseFloat(p+0.100).toFixed(1);
						  document.getElementById('word_space').innerHTML = s;
					        document.getElementById(id).style.wordSpacing  = p-0.100+"px";
					  }
					  
					  
					  /*
					 
					 function Change(){
var p = document.getElementById("vol").value+"px";

var f = document.getElementById('c_id').value;
document.getElementById(f).style.fontSize = p;
}*/
					  
					  </script>
			

				   <div class="row"   style=" padding:0px; margin:0px;  background-color:#fff;    box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.11);  margin:4px;	">
 <div class="col-lg-12" id="" style="margin:0px; width:100%; padding:0px;">
					 
					  
			
			  
					 
					 
                   
				
					  
					  
				  				 

				   </div>
				   
				   </div>


				   <div class="row" id="epaper_opt"  style="   padding:0px; margin:0px;  background-color:#fff;    box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.11);  margin:4px;	">



<div class="col-12" style="width:100%; padding:4px; margin:0px; ">


	



</div>






<input type="number" style="display:none;" id="add_del" value="1">
 </div>


<script>


function Font_set(){
	var gbb = document.getElementById('fonts_fix').value;

var ft = document.getElementById('f_title_t').value;
var ft2 = document.getElementById('f_desc_t').value;
if(ft == ''){
document.getElementById('fon').innerHTML = "<style> ."+gbb+" .f_title {font-family: 'Baloo 2', cursive;}</style>";
}
else{
	document.getElementById('fon').innerHTML = "<style> ."+gbb+" .f_title {font-family: "+ft+";}</style>";
}
if(ft2 == ''){
document.getElementById('fon2').innerHTML = "<style> ."+gbb+" .f_desc {	font-family: 'Martel', serif;}</style>";
}
else{
	document.getElementById('fon2').innerHTML = "<style> ."+gbb+" .f_desc {	font-family: "+ft2+";}</style>";

}
}













function changeDef(cr){  

	
document.getElementById(cr).style.backgroundColor = "#faedee";
document.getElementById(cr).style.opacity = "0.9";

 
}
function changeDef2(cr){  
 
 document.getElementById(cr).style.backgroundColor = "";
document.getElementById(cr).style.opacity = "1";


 

 
}


function Rowup(id){
	document.getElementById('border_show').style.display = "none";
	var po = document.getElementsByClassName('too_row'); // get all elements
	 for(var i = 0; i < po.length; i++){
	    po[i].style.backgroundColor = "#e046ce";
		 po[i].style.color = "#fff";
		 }
	document.getElementById(id).style.display = 'none';
}



function Open_col(rowid  , col_id){
document.getElementById('border_show').style.display = "block";
	var po = document.getElementsByClassName('too_row'); // get all elements
	 for(var i = 0; i < po.length; i++){
	    po[i].style.backgroundColor = "#e046ce";
		 po[i].style.color = "#fff";
		 }
	
	
	var po = document.getElementsByClassName('too'); // get all elements
	 for(var i = 0; i < po.length; i++){
	    po[i].style.display = "none";
		 }
	//document.getElementById(rowid).style.display = "block";
	document.getElementById(col_id).style.backgroundColor  = "#f7bf25";
	document.getElementById(col_id).style.color  = "#000";
	
	
 
	
}



function check_border(id){
	
	
	
	
	if(document.getElementById(id).style.borderLeft != ""){
		document.getElementById('b_left').style.backgroundColor  = '#f7ad8d';
	}else{
		document.getElementById('b_left').style.backgroundColor  = '#faded2';
	}
	
	
	if(document.getElementById(id).style.borderRight != ""){
		document.getElementById('b_right').style.backgroundColor  = '#f7ad8d';
	}else{
		document.getElementById('b_right').style.backgroundColor  = '#faded2';
	}
	
	
	
	if(document.getElementById(id).style.borderTop != ""){
		document.getElementById('b_top').style.backgroundColor  = '#f7ad8d';
	}else{
		document.getElementById('b_top').style.backgroundColor  = '#faded2';
	}
	
	
	
	if(document.getElementById(id).style.borderBottom != ""){
		document.getElementById('b_bottom').style.backgroundColor  = '#f7ad8d';
	}else{
		document.getElementById('b_bottom').style.backgroundColor  = '#faded2';
	}
	
	
	
}
function Hover(hover){
	check_border(hover);
		document.getElementById('main_col_id').value = hover;

	
	  var l_color = document.getElementsByClassName('area_hover');
	                                    for(var i = 0; i < l_color.length; i++){
	                                 	l_color[i].className = 'area_hover';
										
	                                     }
	
   $('#'+hover+'').addClass('area_hover_select');
}


	function Col_row_del(tb){
		
		
	 var ki = document.getElementById(tb);
         var rowCount = ki.rows.length;
		var row = rowCount-1;
  document.getElementById(tb).deleteRow(row);
	
}	


	function M_Row_del(rowid){
		
		document.getElementById('user_90').style.display = 'none';
		document.getElementById('user_90_mess').style.display = 'block';
	
	    var row = document.getElementById("tab4_"+rowid); 
		var row2 = document.getElementById("tab_"+rowid); 
		
		//document.getElementById("tab_logic").deleteRow("tab_"+rowid);
	//	document.getElementById("tab_logic4").deleteRow("tab4_"+rowid);
		
		row.remove();
		row2.remove();
	
	
	
}	






   function Close_sub(){
											  
										var po = document.getElementsByClassName('sub_l'); // get all elements
										
										
										
	                                    for(var i = 0; i < po.length; i++){
	                                 	po[i].style.display = "none";
										
	                                     }}
										 
										 
										 
										 

var unk_a;
var unk_b;
var unk_c;



function Layout_edit(id){
	
Close_sub();
	//document.getElementById(id).style.display = "block";
	
}



function Open_layout(s){
	 var n = s.split("_");

var noo = n[2];
var foo = n[1];




var n = "row"+noo+"_"+foo;
var i = "too_row_"+foo+"_"+noo;
var su = "sub_layout_"+foo;
var h = "hcol_"+foo+"_"+noo;



	document.getElementById(su).style.display = "block";
Open_col(n,i);
Hover(h);

//showPanel(0,'#f44336');


}



function Layout_one(page,no){
	 
 var ki = document.getElementById("tab_logic4");
         var rowCount = ki.rows.length;
var i = "ds-"+Math.floor((Math.random() * 10000) + 1);

CreateRow(i,no);
      	$('#tab_logic4').append('<tr id="tab4_'+(i)+'"><td><div  style="padding:5px; " id="fg'+(i)+'"><center><span><img src="<?= base_url('uploads/icon/loading.gif'); ?>" id="exp_load" style=" width:45px; height:45px;"></span></center>     </div></td></tr>');
   var ki = document.getElementById("tab_logic4");
	      var rowCount = ki.rows.length;
var sno = parseInt(rowCount);

	
	  $.ajax({
				url:"coloum/"+page,
				type:"get",
				data:{id:i , sno:sno},
				success:function(data){
				 $('#fg'+i+'').html(data);	 
				}
			})
				  
							 showPanel(4,'#f44336');		
			close_sutter_popup();
			}
			
			
			function CreateRow(i,type){
				
			
										
										
										
				if(type ==12){
		 $('#tab_logic').append('<tr id="tab_'+(i)+'"><td><div  class="row" style="width:100%; margin:0px; padding:0px; "><div onclick="Open_layout(this.className)"  class="col-12 h_'+(i)+'_1" id="col_12_12_'+(i)+'1" style=" margin:0px;  padding:1px;"><div id="hcol_'+(i)+'_1" class="area_hover"><table style="width:100%;" id="col_12_'+(i)+'_1">  </table></div></div></div></td></tr>');
				}
				
				if(type ==282){
						 $('#tab_logic').append('<tr id="tab_'+(i)+'"><td><div  class="row" style="width:100%; margin:0px; padding:0px; "><div onclick="Open_layout(this.className)"  class="col-2 h_'+(i)+'_1" id="col_282_2_'+(i)+'1" style=" margin:0px;  padding:1px;"><div id="hcol_'+(i)+'_1" class="area_hover"><table style="max-width:100%;" id="col_2_'+(i)+'_1">  </table></div></div><div  onclick="Open_layout(this.className)"   class="col-8 h_'+(i)+'_2" id="col_282_8_'+(i)+'2" style=" margin:0px; padding:1px;  "><div id="hcol_'+(i)+'_2" class="area_hover"><table style="max-width:100%;" id="col_8_'+(i)+'_2">  </table></div> </div><div onclick="Open_layout(this.className)"   class="col-2 h_'+(i)+'_3" id="col_282_2_'+(i)+'3" style="margin:0px; padding:1px; "><div id="hcol_'+(i)+'_3" class="area_hover"> <table style="max-width:100%;" id="col_2_'+(i)+'_3">  </table></div></div></div></td></tr>');
				}
				
				
				if(type ==264){
						 $('#tab_logic').append('<tr id="tab_'+(i)+'"><td><div  class="row" style="width:100%; margin:0px; padding:0px; "><div onclick="Open_layout(this.className)"  class="col-2 h_'+(i)+'_1" id="col_282_2_'+(i)+'1" style=" margin:0px;  padding:1px;"><div id="hcol_'+(i)+'_1" class="area_hover"><table style="max-width:100%;" id="col_2_'+(i)+'_1">  </table></div></div><div  onclick="Open_layout(this.className)"   class="col-6 h_'+(i)+'_2" id="col_264_6_'+(i)+'2" style=" margin:0px; padding:1px;  "><div id="hcol_'+(i)+'_2" class="area_hover"><table style="max-width:100%;" id="col_6_'+(i)+'_2">  </table></div> </div><div onclick="Open_layout(this.className)"   class="col-4 h_'+(i)+'_3" id="col_264_4_'+(i)+'3" style="margin:0px; padding:1px; "><div id="hcol_'+(i)+'_3" class="area_hover"> <table style="max-width:100%;" id="col_4_'+(i)+'_3">  </table></div></div></div></td></tr>');
				}
				
				
				
				
				if(type ==255){
						 $('#tab_logic').append('<tr id="tab_'+(i)+'"><td><div  class="row" style="width:100%; margin:0px; padding:0px; "><div onclick="Open_layout(this.className)"  class="col-2 h_'+(i)+'_1" id="col_282_2_'+(i)+'1" style=" margin:0px;  padding:1px;"><div id="hcol_'+(i)+'_1" class="area_hover"><table style="width:100%;" id="col_2_'+(i)+'_1">  </table></div></div><div  onclick="Open_layout(this.className)"   class="col-5 h_'+(i)+'_2" id="col_255_5_'+(i)+'2" style=" margin:0px; padding:1px;  "><div id="hcol_'+(i)+'_2" class="area_hover"><table style="width:100%;" id="col_5_'+(i)+'_2">  </table></div> </div><div onclick="Open_layout(this.className)"   class="col-5 h_'+(i)+'_3" id="col_255_5_'+(i)+'3" style="margin:0px; padding:1px; "><div id="hcol_'+(i)+'_3" class="area_hover"> <table style="max-width:100%;" id="col_5_'+(i)+'_3">  </table></div></div></div></td></tr>');
				}
				
				
				
					if(type ==2442){
						 $('#tab_logic').append('<tr id="tab_'+(i)+'"><td><div  class="row" style="width:100%; margin:0px; padding:0px; "><div onclick="Open_layout(this.className)"  class="col-2 h_'+(i)+'_1" id="col_282_2_'+(i)+'1" style=" margin:0px;  padding:1px;"><div id="hcol_'+(i)+'_1" class="area_hover"><table style="width:100%;" id="col_2_'+(i)+'_1">  </table></div></div><div  onclick="Open_layout(this.className)"   class="col-4 h_'+(i)+'_2" id="col_2442_4_'+(i)+'2" style=" margin:0px; padding:1px;  "><div id="hcol_'+(i)+'_2" class="area_hover"><table style="width:100%;" id="col_4_'+(i)+'_2">  </table></div> </div> <div  onclick="Open_layout(this.className)"   class="col-4 h_'+(i)+'_3" id="col_2442_4_'+(i)+'3" style=" margin:0px; padding:1px;  "><div id="hcol_'+(i)+'_3" class="area_hover"><table style="max-width:100%;" id="col_4_'+(i)+'_3">  </table></div> </div> <div onclick="Open_layout(this.className)"   class="col-2 h_'+(i)+'_4" id="col_2442_2_'+(i)+'4" style="margin:0px; padding:1px; "><div id="hcol_'+(i)+'_4" class="area_hover"> <table style="max-width:100%;" id="col_2_'+(i)+'_4">  </table></div></div></div></td></tr>');
				}
				
					if(type ==3333){
						 $('#tab_logic').append('<tr id="tab_'+(i)+'"><td><div  class="row" style="width:100%; margin:0px; padding:0px; "><div onclick="Open_layout(this.className)"  class="col-3 h_'+(i)+'_1" id="col_3333_3_'+(i)+'1" style=" margin:0px;  padding:1px;"><div id="hcol_'+(i)+'_1" class="area_hover"><table style="width:100%;" id="col_3_'+(i)+'_1">  </table></div></div><div  onclick="Open_layout(this.className)"   class="col-3 h_'+(i)+'_2" id="col_3333_3_'+(i)+'2" style=" margin:0px; padding:1px;  "><div id="hcol_'+(i)+'_2" class="area_hover"><table style="width:100%;" id="col_3_'+(i)+'_2">  </table></div> </div> <div  onclick="Open_layout(this.className)"   class="col-3 h_'+(i)+'_3" id="col_3333_3_'+(i)+'3" style=" margin:0px; padding:1px;  "><div id="hcol_'+(i)+'_3" class="area_hover"><table style="max-width:100%;" id="col_3_'+(i)+'_3">  </table></div> </div> <div onclick="Open_layout(this.className)"   class="col-3 h_'+(i)+'_4" id="col_3333_3_'+(i)+'4" style="margin:0px; padding:1px; "><div id="hcol_'+(i)+'_4" class="area_hover"> <table style="max-width:100%;" id="col_3_'+(i)+'_4">  </table></div></div></div></td></tr>');
				}
				
					if(type ==39){
		 $('#tab_logic').append('<tr id="tab_'+(i)+'"><td><div  class="row" style="width:100%; margin:0px; padding:0px; "><div onclick="Open_layout(this.className)"  class="col-3 h_'+(i)+'_1" id="col_39_3_'+(i)+'1" style=" margin:0px;  padding:1px;"><div id="hcol_'+(i)+'_1" class="area_hover"><table style="width:100%;" id="col_3_'+(i)+'_1">  </table></div></div><div  onclick="Open_layout(this.className)"   class="col-9 h_'+(i)+'_2" id="col_39_9_'+(i)+'2" style=" margin:0px; padding:1px;  "><div id="hcol_'+(i)+'_2" class="area_hover"><table style="width:100%;" id="col_9_'+(i)+'_2">  </table></div> </div></div></td></tr>');
				}
				
				
					if(type ==48){
		 $('#tab_logic').append('<tr id="tab_'+(i)+'"><td><div  class="row" style="width:100%; margin:0px; padding:0px; "><div onclick="Open_layout(this.className)"  class="col-4 h_'+(i)+'_1" id="col_48_4_'+(i)+'1" style=" margin:0px;  padding:1px;"><div id="hcol_'+(i)+'_1" class="area_hover"><table style="width:100%;" id="col_4_'+(i)+'_1">  </table></div></div><div  onclick="Open_layout(this.className)"   class="col-8 h_'+(i)+'_2" id="col_48_8_'+(i)+'2" style=" margin:0px; padding:1px;  "><div id="hcol_'+(i)+'_2" class="area_hover"><table style="width:100%;" id="col_8_'+(i)+'_2">  </table></div> </div></div></td></tr>');
				}
				
				
				
				
				if(type =='6_6'){
		 $('#tab_logic').append('<tr id="tab_'+(i)+'"><td><div  class="row" style="width:100%; margin:0px; padding:0px; "><div onclick="Open_layout(this.className)"  class="col-6 h_'+(i)+'_1" id="col_66_6_'+(i)+'1" style=" margin:0px;  padding:1px;"><div id="hcol_'+(i)+'_1" class="area_hover"><table style="width:100%;" id="col_6_'+(i)+'_1">  </table></div></div><div  onclick="Open_layout(this.className)"   class="col-6 h_'+(i)+'_2" id="col_66_6_'+(i)+'2" style=" margin:0px; padding:1px;  "><div id="hcol_'+(i)+'_2" class="area_hover"><table style="width:100%;" id="col_6_'+(i)+'_2">  </table></div> </div></div></td></tr>');
				}
				
				if(type =='444'){
						 $('#tab_logic').append('<tr id="tab_'+(i)+'"><td><div  class="row" style="width:100%; margin:0px; padding:0px; "><div onclick="Open_layout(this.className)"  class="col-4 h_'+(i)+'_1" id="col_444_4_'+(i)+'1" style=" margin:0px;  padding:1px;"><div id="hcol_'+(i)+'_1" class="area_hover"><table style="width:100%;" id="col_4_'+(i)+'_1">  </table></div></div><div  onclick="Open_layout(this.className)"   class="col-4 h_'+(i)+'_2" id="col_444_4_'+(i)+'2" style=" margin:0px; padding:1px;  "><div id="hcol_'+(i)+'_2" class="area_hover"><table style="width:100%;" id="col_4_'+(i)+'_2">  </table></div> </div><div onclick="Open_layout(this.className)"   class="col-4 h_'+(i)+'_3" id="col_444_4_'+(i)+'3" style="margin:0px; padding:1px; "><div id="hcol_'+(i)+'_3" class="area_hover"> <table style="max-width:100%;" id="col_4_'+(i)+'_3">  </table></div></div></div></td></tr>');
				}
				
				
				}

















function News_set(page, img ,fd){
var here = unk_a;
var ui = unk_b;

 	//var df = Math.floor(Math.random() * 1000000000);
	var df  = fd;
			 var table = document.getElementById(here);
         var row = table.rows.length;
		 
		 var i = parseInt(row)+1;
 $.ajax({
				url:"themes3/"+page,
				type:"get",
				data:{user_id:"sanket"},
				success:function(data){
		
		
      	$('#'+here+'').append('<tr class="area_hover"  onclick="Hover(this.id)" id="a_a_'+(df)+'"><td><div id="col_style_'+(df)+'">'+data+'</div></td></tr>');
  //  edit_true();
		

		}
			})
	
	
	var f = 
	"<div id='df_"+df+"' class='a_a_"+(df)+"' onmouseover='changeDef(this.className)' onmouseout='changeDef2(this.className)'   onclick='Hello(this.id , this.className)' style='  margin-left:3px; margin-right:3px;  font-size:14px;  cursor:pointer; background-color:#fff; position:relative; '><img class='ad_"+ui+"' id='df_"+df+",a_a_"+df+"' src='img4/"+img+"' style='height:70px;'> <div style='position:absolute; left:0px;  bottom:0px; text-align:center; width:100%; '><i style='color:red;' class='fa fa-close'></i></div></div>";
	
	 var rowCount = $("#"+ui+" td").length;
           
		
			
			
	  var row = document.getElementById(ui);
  var x = row.insertCell(rowCount);
  x.innerHTML = f;
	
}









// function News_set(here , page , ui , img ,fd){
/*
function News_set(here , page , ui , img){
	var df = Math.floor(Math.random() * 1000000000);
	//var df  = fd;
			 var table = document.getElementById(here);
         var row = table.rows.length;
		 
		 var i = parseInt(row)+1;
 $.ajax({
				url:"themes3/"+page,
				type:"get",
				data:{user_id:"sanket"},
				success:function(data){
		
		
      	$('#'+here+'').append('<tr class="area_hover"  onclick="Hover(this.id)" id="a_a_'+(df)+'"><td><div id="col_style_'+(df)+'">'+data+'</div></td></tr>');
  //  edit_true();
		

		}
			})
	
	
	var f = 
	"<div id='df_"+df+"' class='a_a_"+(df)+"' onmouseover='changeDef(this.className)' onmouseout='changeDef2(this.className)'   onclick='Hello(this.id , this.className)' style='  margin-left:3px; margin-right:3px;  font-size:14px;  cursor:pointer; background-color:#fff; position:relative; '><img class='ad_"+ui+"' id='df_"+df+",a_a_"+df+"' src='img4/"+img+"' style='height:70px;'> <div style='position:absolute; left:0px;  bottom:0px; text-align:center; width:100%; '><i style='color:red;' class='fa fa-close'></i></div></div>";
	
	 var rowCount = $("#"+ui+" td").length;
           
		
			
			
	  var row = document.getElementById(ui);
  var x = row.insertCell(rowCount);
  x.innerHTML = f;
	
}
	*/	
	
		
	
	
    
function Hello(id , cl){
	document.getElementById('user_90').style.display = 'none';
	document.getElementById('user_90_mess').style.display = 'block';
	 var row = document.getElementById(cl); 
	 var w = document.getElementById(id); 
		row.remove();
		w.remove();
		
}












</script>




				  
				
				  
				  
				  <div class="row" id="bot_opt">
				   <div class="col-lg-12" style="">
 <div class="col-lg-12" style="padding:8px; text-align:left;">
					  
				
		<div id="side_btn" style="position:fixed; text-align:right; transition: 0.5s; background-color:#fff; border-radius:20px;  padding:0px; bottom:15px; right:15px;">
<table style="">



 




	<tr>
	<td onclick="topFunction(); Draft('update'); " id="draft_view"  style="float:right; ">
   <div class="sd "  style=" cursor:pointer; width:90px; height:90px;	  box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2); z-index:0; color:#000;  padding:5px;  font-size:32px; border:none; border-radius:50%; background-color:#f5b942;  ">
	<div style="text-align:center;">
	<center><img src="<?= base_url('uploads/icon/tick.png'); ?>" id="dr_img" style="display:none; text-align:center; height:20px; "></center>
	<div style="font-size:14px; ">
	<center><div class="sd" style="height:30px; width:30px; border-radius:50%; background-color:#fff;"><i style="font-size:18px;" class="fa fa-save"></i></div></center>
	<div>Save</div></div>
		<center></center>

	</div>
	</div>
	</td>
	
	</tr>
	<tr>
	
	<td onclick="topFunction(); Export(); "  style="float:right; ">
   <div class="sd "  style=" cursor:pointer; width:90px; height:90px;	  box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2); z-index:0; color:#fff;  padding:5px;  font-size:32px; border:none; border-radius:50%; background-color:#3895ff;  ">
	<div style="text-align:center;">
	<div style="font-size:30px;  ">
	<center><div class="sd" style="height:30px; width:30px; border-radius:50%; background-color:#fff;"><img src="img2/export.png" style="height:15px;"></div><div style="font-size:14px;">Export</div>
	<center></center>

	
	
	</center>
	</div>
	
	</div>
	</div>
	</td>
	</tr>
	<tr>
	<td onclick="topFunction(); setTimeout(downl,1000)" onclick="myClick();" style="display:none; ">
   <div class="sd "  style=" cursor:pointer; width:100px; height:100px;	  box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2); z-index:0; color:#fff;  padding:15px;  font-size:32px; border:none; border-radius:50%; background-color:red;  ">
	<div> <i  class="fa fa-download"></i><br><div style="font-size:14px;">Save</div>
	</div>
	</div>
	</td>
	

</tr>


   <tr  style=" " >
		  <td onclick="openNav();" style="float:right;">
  <div class="sd zoom-in-out-box" style="color:#fff; width:90px; height:90px;  cursor:pointer;	  box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);  color:#fff; background-color:green; padding:15px; border-radius:50%;">
  <div><i id="all"   class=" fa fa-home" style="font-size:32px;   cursor:pointer;"></i><br><div style="font-size:14px;">Home</div>
  </div>
  </div></td>
	</tr>
	



</table>
   </div>

                      </div>
					


                         </div>
				  </div>

				    </div> 
					
</div>


</div>

<div id="edit_epaper">
 <html lang="en">
<head>
<meta charset="UTF-8">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<style>
  #image-container {
    height: 100vh;
    overflow: auto;
    position: relative;
	
	  
	
  }
  #zoomable-image {
	  overflow:auto;
    width: 100%;
    transition: transform 0.000001s ease;
    transform-origin: top left; /* Set the transformation origin to top left */
  }
  
  
  .btn_circle{
   color:#fff;
   font-weight:bold;
  	box-shadow: inset 3px 3px 5px 0 rgba(0, 0, 0, 0.2), inset -3px -3px 5px 0 rgba(255, 255, 255, 0.2);

border-radius:2px;
   
  border:none;
  
  padding:4px 8px;
  cursor:pointer;
  }
  
  
  
  
  
  .bottom_btn{
  background-color:#666;
  color:#fff;
 
  
  border:none;
  
  padding:8px 12px;
  cursor:pointer;
  }
  



::-webkit-scrollbar-track {
}
 

::-webkit-scrollbar-thumb {

  background: #bbbdbb; 
}


::-webkit-scrollbar-thumb:hover {
}



.selector{
	
	padding:8px;
	border:0.5px solid #1b5775;
	border-radius:5px;
	font-size:14px;
}


.tab_txt_row td{
	padding-right:15px;
}

.bottom_nav:hover{
	background-color:rgba(0, 0, 0, 1);
}

.bottom_nav{
	background-color:rgba(0, 0, 0, 0.8);
}

.btn_exports{
	border:none;
	font-weight:bold;
	width:100%;
	color:#fff;
	  	box-shadow: inset 3px 3px 5px 0 rgba(0, 0, 0, 0.2), inset -3px -3px 5px 0 rgba(255, 255, 255, 0.2);
border-radius:5px;
padding:40px 10px;
margin-bottom:20px;
}
  
</style>
</head>
<body onwheel="zoomImage(event)" style="margin:0px; padding:0px; background-color: #ebe8bc;">
<div style="position:relative;">


<div class="row"  style="margin:0px; width:100%; padding:0px;">
 
<div class="col-lg-8" style="position:relative; height:100vh;   margin:0px; padding:0px;">
<div  class="bottom_nav epaper_opened"  style=" z-index:11; position:absolute; bottom:0px; left:0px;  border-top:1px solid #858482; color:#fff; font-weight:bold;  width:100%;   ">




<div class="epaper_opened" style="width:100%; display:none; text-align:left;">
<table style="width:100%;">
<tr>
<td>

 
  <div class=""  id="pages_here" style="text-align:left; padding:0px; margin:0px; width:100%; margin:0px;	">

</div>
</td>

<td style="text-align:right;">
 <button style="background-color:#03a32e;   font-weight:bold;  color:#fff;" class="bottom_btn" onClick="Draft('update');">
 <center><img src="<?= base_url('uploads/icon/loading.gif'); ?>" id="s_load" style=" display:none; width:15px; height:15px;"></center>
 <div><i class="fa fa-save"></i>
 Save page </div>
</button>

 <button style=" background-color:#ed1d15;    color:#fff; font-weight:bold; " onclick="Export();" class="bottom_btn"><img src="img2/pdf.png" style="height:21px;"> <span><img src="<?= base_url('uploads/icon/loading.gif'); ?>" id="exp_load" style=" display:none; width:15px;  height:15px;"></span>  Export in PDF</button>
&nbsp; 
</td>
</tr>
</table>
</div>


</div>

<div style="height:100%; padding:2px; background-color:#f5f4e9; ">

<div id="image-container"   style="width:100%; border-left:1px dashed #000; background-color:#e3e3e3; padding:4px; height:100%;  " >
  <div id="zoomable-image" style="margin-bottom:5%;  ">
 
  <div class="epaper_opened"  >
    
    <div style=" margin-left:10px; text-align:left;" id="Theme_here"></div> 
	</div>
	 
	  <div class="epaper_export" style="height:100%;  ">
<div  id="profile">
</div>
	</div>
	
     <br><br><br><br><br><br>

  </div> 
  
</div>
 
</div>




</div>
<div class="col-lg-4 editing_tab" style=" position:relative; height:100vh; overflow:auto; margin:0px; padding:0px;">
<div class="home_class" style="display:none; height:100vh; padding:10px; margin:0px; background-color:#fff;">
<div id="related" style=" ">

	</div>
</div>

<div class="epaper_opened" style="display:none;  height:100%;  height:100%; ">
 
 <div  style="display:flex;  flex-direction: column; height:100%; ">

<div  style="     padding:0px 0px;  color:#fff; font-weight:bold;  width:100%;   ">
<div style="width:100%;   ">
<table style="width:100%;">
<tr>
 
<td style="text-align:center; width:23%;  padding:2px;">
 <button style="width:100%; padding:5px; background-color:#36342e;   " class="btn_circle" onclick="openShutter('h',1);"><div><img src="img2/icons/ic_header_white.png" style="height:24px;"></img></div> Headers</button>
 </td>
 <td style="text-align:center; width:23%;   padding:2px;">
 <button style="width:100%;padding:5px;  background-color:#36342e; " onclick="openShutter(1,1);" class="btn_circle"><div><img src="img2/icons/ic_layout_white.png" style="height:24px;"></img></div> Layout</button>
 </td>
 <td style="text-align:center; width:23%; padding:2px; ">
 <button style="width:100%; padding:5px;  background-color:#36342e; " onclick="openShutter('f',1);"  class="btn_circle"><div><img src="img2/icons/ic_footer_white.png" style="height:24px;"></img></div> Footers</button>
 </td>
 
  <td style="text-align:center; width:23%; padding:2px;">
 <button style="width:100%; padding:5px;  background-color:#36342e;  ;"  onclick="openShutter('o',2);"  class="btn_circle"><div><img src="img2/icons/ic_setting_white.png" style="height:24px;"></img></div> Other</button>
 </td>
 
 
 
   <td style="text-align:center; width:8%; padding:2px;">
 
 <button class="bottom_btn" style="width:100%;  padding:5px;" onclick="toggleScreen();"><i class="fa fa-expand"></i></button>
 </td>
 


 
</tr>
 
 


</table>

</div>
</div>



<div style=" flex:1; background-color:#ede8d3;  height:100%; position:relative;  text-align:right;  " >
 

<div class="shutter_popup" id="myShutter" style="width:100%; background-color:#fff; height:0px;">
<div style=" width:100%; height:100%; display:flex;  flex-direction: column; ">

<div style="text-align:right; padding:5px;">
<table style="width:100%;">
<tr>
<td>
 
</td>

<td style="text-align:right;   ">
<button onclick="close_sutter_popup();"  style="background-color:red; color:#fff; padding:8px 25px; font-weight:normal; border:none;"><i class="fa fa-times" style="  cursor:pointer; font-size:16px;" ></i></button>
</td>
</tr>
</table>

</div>

<div style="flex:1; overflow:auto;" id="full_shutter">
 
 <div style="flex:1; overflow:auto;" id="shutter_data" >
 </div>
 <div  style="flex:1; background-color:#fff; height:100%; display:none; overflow:auto;" id="page_setting">
 	   <div class="" style=" margin:0px; font-size:28px; text-align:center; padding:0px;">
 
<div  >500 X <span class="value">770</span></div>
<input type="range" min="300" max="770" step="10" value="770">

<script>



function setTxtfont(fo){
	 
	var inthis = document.getElementById('c_id').value;
document.getElementById(inthis).style.fontFamily  = fo;

}

function Change_font2(ty,fo){

	var fname = document.getElementById(fo).style.fontFamily; 
var inthis = document.getElementById('c_id').value;

document.getElementById(inthis).style.fontFamily  = fname;
	
	
}


function Change_font(ty,fo){
    topFunction();
	var fname = fo; 
    document.getElementById(ty+'_t').value = fname;
	var bc_color = document.getElementsByClassName(ty); 
    for(var i = 0; i < bc_color.length; i++){
	bc_color[i].style.fontFamily  = fname;
	}
	
	Font_set();
}











var elem = document.querySelector('input[type="range"]');

var rangeValue = function(){
  var newValue = elem.value;
  var target = document.querySelector('.value');
  
  target.innerHTML = newValue;
document.getElementById("photo").style.height = newValue+"px";

}

elem.addEventListener("input", rangeValue);









</script>

	   </div>
	 <div style="padding:5px 10px; font-size:12px;">
	 
	 <table   style="width:100%;">
	 	 <tr>
	 <td style="width:50%; text-align:left; ">
	  <b>Title Font</b>
	 </td>
	 
	 
	  <td style="width:50%; text-align:left;">
	  <b>Description Font</b>
	 </td>
	 
	 </tr>
	 
	 <tr>
	 <td style="width:50%; padding-right:5px;">
	  <select  style="width:100%;"  onchange="Change_font('f_title' , this.value);" class="selector" id="fontSelector_title">
   
 </select>
	 </td>
	 
	 
	  <td style="width:50%; padding-left:5px;">
	  <select  style="width:100%;"  onchange="Change_font('f_desc' , this.value);" class="selector" id="fontSelector_desc">
   
 </select>
	 </td>
	 
	 </tr>
	 </table>
 
 
 
 
  
 
 	 	 </div>
 </div>
 
 
 
</div>
</div>
</div>	











<div class="shutter_popup_bottom" id="myShutterBottom" style="width:100%; border-top:1px solid #000; background-color:#fff; height:0px;">
<div style=" width:100%; height:100%; display:flex;  flex-direction: column; ">

<div style="text-align:right;   width:100%; ">


<table style="width:100%;">
<tr>
<td>
<div id="border_show" style="padding-left:4px; display:none; overflow:auto; ">
<input type="text" value="" style="display:none;" id="main_col_id">

<table>
<tr>
<td><label style="  font-size:12px;">Border Styles</label></td>


<td><label id="b_left" class="b_set sd" style=" border-left:2px solid #636362;" onclick="Set_border('l',this.id);">L</label></td>
<td><label id="b_right" class="b_set sd" style=" border-right:2px solid #636362;" onclick="Set_border('r',this.id);">R</label></td>
<td><label id="b_top" class="b_set sd" style=" border-top:2px solid #636362;" onclick="Set_border('t',this.id);">T</label></td>
<td><label id="b_bottom" class="b_set sd" style=" border-bottom:2px solid #636362;" onclick="Set_border('b',this.id);">B</label></td>
</tr>
</table>
</div>
</td>

<td style="text-align:right;   ">
<button onclick="close_sutter_popup_bottom();"  style="padding:8px 25px; font-weight:normal; background-color:red; border:none;"><i class="fa fa-times" style="color:#fff; cursor:pointer; font-size:16px;" ></i>
</button>
</td>
</tr>
</table>


</div>

<div style="flex:1; overflow:auto;" id="full_shutter_bottom">


 <div style="height:100%; display:flex;  flex-direction: column;" id="bottom_shutter_data" >
 </div>
</div>
</div>


</div>	










<div class="tabContainer" style="height:100%; ">
    <div class="buttonContainer" style="height:100%;  ">
	<div class="tab_scroll" id="bot_opt2" style="display:none;">
	
	
		<table><tr>
		  	  <td><button onclick="Close_tab();"><i class="fa fa-close"></i>  </button></td>
			  
			          <td><button onclick="showPanel(1,'#f44336'); "><i class="fa fa-edit"></i> Edit</button></td>



       
       <td> <button onclick="showPanel(2,'#f44336'); showPanel1(0,'#316e66');">Header</button></td>
	          <td> <button onclick="showPanel(3,'#f44336')">Sub Header</button></td>
			   <td><button onclick="showPanel(4,'#f44336')"> Layout</button></td>
       <td style="display:none;"> <button onclick="showPanel(5,'#f44336')">2nd Page Header</button></td>
       <td> <button style=" " onclick="showPanel(6,'#f44336')">Footer</button></td>
	  <td><button onclick="showPanel(7,'#f44336'); showPanelf(0,'#fcba03');"><i class="fa fa-cog"></i> Page  </button></td>

	   
  
	</tr>
	</table>
	
		 
	</div>
	<script>
	 var gffk;
	function Check_ho(){
		topFunction();
		if(gffk == 1){
		OPen_opt(2,'h,1');
		}
		else{
			OPen_opt(2,'h2,1');
		}
	}
	
	function OPen_opt(dv,bn){
		
		
				
 		showPanel(dv,'#f44336');
		if(dv == 2){
		 showPanel1(0,'#316e66');
		}
		if(dv == 7){
			showPanelf(7,'#fcba03');
			
		}
		
			
		
	}
	
	
	
	function Close_tab(){
		document.getElementById('tabs_content').style.display = "none";
		 showPanel(0,'#f44336');
	}
	
	</script>
	<div id="tabs_content" style="height:100%;">
	   <div class="tabPanel" style="width:100%; height:100%;">
	   <div class="sd" style="height:100%;  padding-bottom:100px;	   width:100%;">
	   <div style="width:100%; text-align:center;">
	   <div style="margin-top:20px;">
	   <label onclick="toggleScreen();" style="cursor:pointer; padding:20px 40px;  border:1px solid #000; color:grey; border-radius:10px;">
	   <i style="font-size:29px;" class="fa fa-expand"></i> </label>
	    	   <div style="font-size:18px; margin-top:10px;"><b>F11</b> for Full Screen</div>

	   </div>
	   
	   
	   
	   </div>
	   </div>
		</div>
		
		 <div class="tabPanel">
		 

		 <div id="user_90" style="">
					  <div style=" padding:5px; ">
					 

	  <div style="   ">
					 

<div style=" padding:0px;   max-width:1000000000px; overflow:auto;" >
<table style=" "><tr>




<td style=" white-space: nowrap;  padding-left:5px; padding:2px; ">

<table style="">
<tr>
<td><img src="img2/linef.png" style="height:25px; background-color:#fff; padding:3px; "></td>

<td  OnClick="Minusfont();" style="padding:1px 10px;  font-size:12px; cursor:pointer; text-align:center; background-color:#1c98b8;  color:#fff; border-top-left-radius:4px; border-bottom-left-radius:4px;"> -</td>
<td style=" background-color:#def6fc; padding:1px 10px; text-align:center; color:#000; "><label class="" id="fontsize"  style="padding:1px; font-size:12px;   font-weight:bold;"></label></td>
<td onclick="Plusfont()"  style=" padding:1px 10px; font-size:12px; cursor:pointer; text-align:center; background-color:#1c98b8;  color:#fff; border-top-right-radius:4px; border-bottom-right-radius:4x;">+</td>

</tr>
</table>
</td>



<td style=" white-space:  nowrap; padding:2px; border-left:1px solid #000; ">

<table>
<tr>
<td><img src="<?= base_url('uploads/icon/linef.png'); ?>" style="height:25px; background-color:#fff; padding:3px; "></td>
<td  OnClick="minusheight();" style="padding:1px 10px;  font-size:12px; cursor:pointer; text-align:center; background-color:#736363;  color:#fff; border-top-left-radius:4px; border-bottom-left-radius:4px;"> -</td>
<td style=" background-color:#999; padding:1px 10px; text-align:center; color:#fff; "><label class="" id="lineheight"  style="padding:1px; font-size:12px;   font-weight:bold;"></label></td>
<td onclick="Plusheight()"  style=" padding:1px 10px; font-size:12px; cursor:pointer; text-align:center; background-color:#736363;  color:#fff; border-top-right-radius:4px; border-bottom-right-radius:4px;">+</td>

</tr>
</table>
</td>

<td style=" white-space: nowrap; padding:2px; border-left:1px solid #000; ">

<table>
<tr>
<td><img src="<?= base_url('uploads/icon/lines.png'); ?>" style="height:25px; background-color:#fff; padding:3px; "></td>

<td  OnClick="minusspace();" style="padding:1px 10px;  font-size:12px; cursor:pointer; text-align:center; background-color:#736363;  color:#fff; border-top-left-radius:4px; border-bottom-left-radius:4px;"> -</td>
<td style=" background-color:#999; padding:1px 10px; text-align:center; color:#fff; "><label class="" id="word_space"  style="padding:1px; font-size:12px;   font-weight:bold;"></label></td>
<td onclick="Plusspace()"  style=" padding:1px 10px; font-size:12px; cursor:pointer; text-align:center; background-color:#736363;  color:#fff; border-top-right-radius:4px; border-bottom-right-radius:4px;">+</td>

</tr>
</table>
</td>


</tr>
<tr>

<td colspan="3" style=" font-size:13px; padding:8px 0px; padding-left:6px;   white-space: nowrap;   ">

<table class="tab_txt_row">


<tr style="font-size:18px;">
<td><i class="fa fa-bold" style="cursor:pointer;" onclick="boldText();" aria-hidden="true"></i></td>
<td><i class="fa fa-italic" style="cursor:pointer;" onclick="italicText();" aria-hidden="true"></i></td>
<td><i class="fa fa-underline" style="cursor:pointer;" onclick="underlineText();" aria-hidden="true"></i></td>
<td><i class="fa fa-align-left" style="cursor:pointer;" onclick="Alignment_txt('Left');" aria-hidden="true"></i></td>
<td><i class="fa fa-align-center" style="cursor:pointer;" onclick="Alignment_txt('Center');" aria-hidden="true"></i></td>
<td><i class="fa fa-align-right" style="cursor:pointer;" onclick="Alignment_txt('Right');" aria-hidden="true"></i></td>
<td><i class="fa fa-align-justify" style="cursor:pointer;" onclick="Alignment_txt('Justify');" aria-hidden="true"></i></td>
</tr>


</table>
</td>


 




<script>
	

function boldText(){
	var txt_cg = document.getElementById('c_id').value;
    var target = document.getElementById(txt_cg);
    if( target.style.fontWeight == "bolder") {
        target.style.fontWeight = "normal";
    } else {
        target.style.fontWeight = "bolder";
    }
}



function italicText(){
	var txt_cg = document.getElementById('c_id').value;
    var target = document.getElementById(txt_cg);
    if( target.style.fontStyle == "italic" ) {
        target.style.fontStyle = "normal";
    } else {
        target.style.fontStyle = "italic";
    }
}

function underlineText(){
	var txt_cg = document.getElementById('c_id').value;
    var target = document.getElementById(txt_cg);
    if( target.style.textDecoration == "underline" ) {
        target.style.textDecoration = "none";
    } else {
        target.style.textDecoration = "underline";
    }
}


function Alignment_txt(align){
	var txt_cg = document.getElementById('c_id').value;
	document.getElementById(txt_cg).style.textAlign  = align;
}
</script>






</tr></table>
</div>

	
 </div>

	 <input type="text" id="c_id" style="display:none;">
	 <div style="text-align:left;">
	 <div style="padding:0px; background-color:#fff; padding:5px; ">
                           <textarea  style="width:100%; border:none;     font-size:16px; height:150px; padding:5px; "   name="input-text" onPaste="Paste(this.id , 'title_here' , 'v');" id="Text_here" spellcheck="false"> </textarea>
</div>

 <div style="width:100%; padding:10px 0px; ">

 <table>
 <tr>
 <td style="width:60px;">
 <input type="color"  oninput="ColChange(this.value);"  id="font_colorPicker" value="#ff0000">  
 </td>
 <td>
 Font Color
 </td>
 </tr>
 <tr>
   
   
  <td colspan="2">
  
   <select  class="selector" onchange="setFontLang(this.value);" style="width:80px; font-weight:bold;" id="langSelector">
    <option class="fontOption" value="1">हिंदी</option>
    <option class="fontOption" value="2">English</option>
	<option class="fontOption" value="3">ગુજરાતી</option>
    <option class="fontOption" value="4">తెలుగు (Telgu)</option>
 
 </select>

   <select  style="width:160px;"  onchange="setTxtfont(this.value);" class="selector" id="fontSelector">
   
 </select>
  </td>
 
 





 </tr>
 </table>
 </div>
</div>
 



<div class="tabContainerf2" style="display:none; padding:0px;">
    <div class="buttonContainerf2">
	<div class="tab_scrollf2">
	<table><tr>
				<td style="display:none;"> <button onclick="showPanelf2(0,'#fcba03')">X </button></td>
 <td style="font-weight:bold; "> Fonts &nbsp; </td>
        <td><button onclick="showPanelf2(1,'#fcba03')">हिंदी </button></td>
	        <td><button onclick="showPanelf2(2,'#fcba03')">ગુજરાતી </button></td>
			<td><button onclick="showPanelf2(3,'#fcba03')">తెలుగు (Telgu) </button></td>
</tr>
	</table>
	</div>
	<div id="tabs_contentf2">
	 <div class="tabPanelf2"> 
	 </div>
	
	  <div class="tabPanelf2">  

		 
		 <div class="font_show_div" style="padding-bottom:5px; overflow:auto; max-width:100%;">
		 <table>
		 <tr>

		<td> <label class="font_show" id="f1" style="font-family: 'Akshar', sans-serif; " onclick='Change_font2("f_title",this.id)'> आज की ताज़ा खबरें </label></td>
		<td><label class="font_show" id="f3" style="font-family: 'Sahitya', serif;" onclick='Change_font2("f_title",this.id)'> आज की ताज़ा खबरें </label></td>
				<td><label class="font_show" id="f5" style="font-family: 'Teko', sans-serif;" onclick='Change_font2("f_title",this.id)'> आज की ताज़ा खबरें </label></td>
       <td><label class="font_show" id="f6" style="font-family: 'Baloo 2', cursive;" onclick='Change_font2("f_title",this.id)'> आज की ताज़ा खबरें </label></td>
	   <td><label class="font_show" id="f7" style="font-family: 'Palanquin', sans-serif;" onclick='Change_font2("f_title",this.id)'> आज की ताज़ा खबरें </label></td>
	   <td><label class="font_show" id="f12" style="font-family: 'Biryani', sans-serif;" onclick='Change_font2("f_title",this.id)'> आज की ताज़ा खबरें </label></td>
  </tr>
				 </table>
				 </div>
			
				 
		 
		 <div class="font_show_div2ff" style="padding-bottom:5px; overflow:auto; max-width:100%;">
		 <table>
		 <tr>
		 		<td> <label class="font_show" id="f101" style="font-family: 'Sura', serif;" onclick='Change_font2("f_desc",this.id)'> समाचार नवीनतम घटनाओं और समसामयिक विषयों पर अद्यतन सूचनाओं को कहते हैं।</label></td>

<td> <label class="font_show" id="f11" style="font-family: 'Tiro Devanagari Marathi', serif; " onclick='Change_font2("f_desc",this.id)'> समाचार नवीनतम घटनाओं और समसामयिक विषयों पर अद्यतन सूचनाओं को कहते हैं।</label></td>
		<td> <label class="font_show" id="f3" style="font-family: 'Tiro Devanagari Hindi', serif; " onclick='Change_font2("f_desc",this.id)'> समाचार नवीनतम घटनाओं और समसामयिक विषयों पर अद्यतन सूचनाओं को कहते हैं।</label></td>
		<td> <label class="font_show" id="f4" style="font-family: 'Martel', serif;"                 onclick='Change_font2("f_desc",this.id)'> समाचार नवीनतम घटनाओं और समसामयिक विषयों पर अद्यतन सूचनाओं को कहते हैं।</label></td>
		<td> <label class="font_show" id="f7" style="font-family: 'Eczar', serif; " onclick='Change_font2("f_desc",this.id)'>समाचार नवीनतम घटनाओं और समसामयिक विषयों पर अद्यतन सूचनाओं को कहते हैं ।</label></td>
		
				<td> <label class="font_show" id="f8" style="font-family: 'Noto Sans Devanagari', sans-serif; " onclick='Change_font2("f_desc",this.id)'>समाचार नवीनतम घटनाओं और समसामयिक विषयों पर अद्यतन सूचनाओं को कहते हैं ।</label></td>
				<td> <label class="font_show" id="f10" style="font-family: 'Rajdhani', sans-serif; " onclick='Change_font2("f_desc",this.id)'>समाचार नवीनतम घटनाओं और समसामयिक विषयों पर अद्यतन सूचनाओं को कहते हैं ।</label></td>

			</tr>
				 </table>
				 </div>
	 </div>
	   <div class="tabPanelf2">  
		
		 
		 <div class="font_show_div" style="padding-bottom:5px; overflow:auto; max-width:100%;">
		 <table>
		 <tr>
		<td> <label class="font_show" id="f13" style="font-family: 'Noto Serif Gujarati', serif; " onclick='Change_font2("f_title",this.id)'> આજ કી તાઝા ખબરેં </label></td>
		
		<td> <label class="font_show" id="f14" style="font-family: 'Hind Vadodara', sans-serif;" onclick='Change_font2("f_title",this.id)'> આજ કી તાઝા ખબરેં </label></td>

</tr>
				 </table>
				 </div>
			
				 
		 
		 <div class="font_show_div2ff" style="padding-bottom:5px; overflow:auto; max-width:100%;">
		 <table>
		 <tr>
		 		<td> <label class="font_show" id="f14" style="font-family: 'Mukta Vaani', sans-serif;" onclick='Change_font2("f_desc",this.id)'>  સમાચાર તાજેતરની ઘટનાઓ અને વર્તમાન બાબતો પર અપડેટ કરેલી માહિતીનો સંદર્ભ આપે છે.</label></td>
</tr>
				 </table>
				 </div>
		</div>
		
		
			  <div class="tabPanelf2">  
		  <br>
	 <label>Title Fonts</label>
		 
		 <div class="font_show_div" style="padding-bottom:5px; overflow:auto; max-width:100%;">
		 <table>
		 <tr>
		<td> <label class="font_show" id="f133" style="font-family: 'Akaya Telivigala', cursive; " onclick='Change_font2("f_title",this.id)'>ఆజ్ కి తాజా కబురెన్  </label></td>
		
		<td> <label class="font_show" id="f144" style="font-family: 'Ramabhadra', sans-serif;" onclick='Change_font2("f_title",this.id)'>ఆజ్ కి తాజా కబురెన్ </label></td>
		<td> <label class="font_show" id="f14g4" style="font-family: 'Tenali Ramakrishna', sans-serif;" onclick='Change_font2("f_title",this.id)'> ఆజ్ కి తాజా కబురెన్ </label></td>

		<td> <label class="font_show" id="f14d4" style="font-family: 'Timmana', sans-serif;" onclick='Change_font2("f_title",this.id)'>ఆజ్ కి తాజా కబురెన్ </label></td>
		<td> <label class="font_show" id="f14fd4" style="font-family: 'Noto Sans Telugu', sans-serif;" onclick='Change_font2("f_title",this.id)'>ఆజ్ కి తాజా కబురెన్ </label></td>

</tr>
				 </table>
				 </div>
			 <br>
		 
			 <label>Description Fonts</label>
		 
		 <div class="font_show_div2ff" style="padding-bottom:5px; overflow:auto; max-width:100%;">
		 <table>
		 <tr>
		 		<td> <label class="font_show" id="f1b4" style="font-family: 'Akaya Telivigala', cursive;" onclick='Change_font2("f_desc",this.id)'>  వార్తలు తాజా ఈవెంట్‌లు మరియు ప్రస్తుత అంశాలపై నవీకరించబడిన సమాచారాన్ని సూచిస్తాయి.</label></td>
		 		<td> <label class="font_show" id="f11b4" style="font-family: 'Ramabhadra', sans-serif;" onclick='Change_font2("f_desc",this.id)'>  వార్తలు తాజా ఈవెంట్‌లు మరియు ప్రస్తుత అంశాలపై నవీకరించబడిన సమాచారాన్ని సూచిస్తాయి.</label></td>
		 		<td> <label class="font_show" id="f21b4" style="font-family: 'Tenali Ramakrishna', sans-serif;" onclick='Change_font2("f_desc",this.id)'>  వార్తలు తాజా ఈవెంట్‌లు మరియు ప్రస్తుత అంశాలపై నవీకరించబడిన సమాచారాన్ని సూచిస్తాయి.</label></td>
		 		<td> <label class="font_show" id="f31b4" style="font-family: 'Timmana', sans-serif;" onclick='Change_font2("f_desc",this.id)'>  వార్తలు తాజా ఈవెంట్‌లు మరియు ప్రస్తుత అంశాలపై నవీకరించబడిన సమాచారాన్ని సూచిస్తాయి.</label></td>
		 		<td> <label class="font_show" id="f41b4" style="font-family: 'Noto Sans Telugu', sans-serif;" onclick='Change_font2("f_desc",this.id)'>  వార్తలు తాజా ఈవెంట్‌లు మరియు ప్రస్తుత అంశాలపై నవీకరించబడిన సమాచారాన్ని సూచిస్తాయి.</label></td>

	
			</tr>
				 </table>
				 </div>
				 
	</div>
	
	  </div>
</div>
	</div>







					 </div>
					  
                  </div>


 
		 <div id="user_90_mess" style="text-align:center; ">
		




		</div>
		</div>
		

	    <div class="tabPanel">  







<div class="tabContainer1">
    <div class="buttonContainer1">
	<div class="tab_scroll1">
	<table><tr>
        <td><button onclick="showPanel1(0,'#316e66')">Front Page Header</button></td>
       <td> <button onclick="showPanel1(1,'#316e66')">Other Page Header</button></td>
	          <td> <button onclick="showPanel1(2,'#316e66')"><img src="img2/color2.png" style="height:20px; background-color:#fff; border-radius:50%; "></button></td>
	        

	   
  
	</tr>
	</table>
	</div>
	<div id="tabs_content1">
	  <div class="tabPanel1">  
	  					  
<div class="row"  id="Header_styles" style="width:100%;   margin:0px; padding:0px;">






<div class="col-12" style="background-color:#f0f1f2;">
<div class="row"  id="Header_styles" style="width:100%;   margin:0px; padding:0px;">
<div class="col-12 col-lg-6 headers"  style="padding:8px;">
<div class="col_div sd " style="cursor:pointer; border:2px solid #000; font-weight:bold; height:50px; padding:3px 8px; " onclick="SetHeader_here('h1');">

<i class="fa fa-picture-o" style="font-size:25px;" aria-hidden="true"></i>  &nbsp;&nbsp; Full Image


</div>
</div>
<div class="col-12 col-lg-6 headers" style="padding:8px;">
<div class="col_div " style="cursor:pointer;   box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19); padding:3px 8px; " onclick="SetHeader('t_header_22.php' , 't_head1');"><img src="elements/t_header_22.png" style="width:100%;"></div>
</div>
<div class="col-12 col-lg-6 headers" style="padding:8px;">
<div class="col_div " style="cursor:pointer;   box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19); padding:3px 8px; " onclick="SetHeader('t_header_21.php' , 't_head1');"><img src="elements/t_header_21.png" style="width:100%;"></div>
</div>
<div class="col-12 col-lg-6 headers" style="padding:8px;">
<div class="col_div " style="cursor:pointer;   box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19); padding:3px 8px; " onclick="SetHeader('t_header_20.php' , 't_head1');"><img src="elements/t_header_20.png" style="width:100%;"></div>
</div>
<div class="col-12 col-lg-6 headers" style="padding:8px;">
<div class="col_div " style="cursor:pointer;   box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19); padding:3px 8px; " onclick="SetHeader('t_header_19.php' , 't_head1');"><img src="elements/t_header_19.png" style="width:100%;"></div>
</div>
<div class="col-12 col-lg-6 headers" style="padding:8px;">
<div class="col_div " style="cursor:pointer;   box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19); padding:3px 8px; " onclick="SetHeader('t_header_18.php' , 't_head1');"><img src="elements/t_header_18.png" style="width:100%;"></div>
</div>
<div class="col-12 col-lg-6 headers" style="padding:8px;">
<div class="col_div " style="cursor:pointer;   box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19); padding:3px 8px; " onclick="SetHeader('t_header_17.php' , 't_head1');"><img src="elements/t_header_17.png" style="width:100%;"></div>
</div>
<div class="col-12 col-lg-6 headers" style="padding:8px;">
<div class="col_div " style="cursor:pointer;   box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19); padding:3px 8px; " onclick="SetHeader('t_header_16.php' , 't_head1');"><img src="elements/t_header_16.png" style="width:100%;"></div>
</div>
<div class="col-12 col-lg-6 headers" style="padding:8px;">
<div class="col_div " style="cursor:pointer;   box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19); padding:3px 8px; " onclick="SetHeader('t_header_15.php' , 't_head1');"><img src="elements/t_header_15.png" style="width:100%;"></div>
</div>
<div class="col-12 col-lg-6 headers" style="padding:8px;">
<div class="col_div " style="cursor:pointer;   box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19); padding:3px 8px; " onclick="SetHeader('t_header_14.php' , 't_head1');"><img src="elements/t_header_14.png" style="width:100%;"></div>
</div>
<div class="col-12 col-lg-6 headers" style="padding:8px;">
<div class="col_div " style="cursor:pointer;   box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19); padding:3px 8px; " onclick="SetHeader('t_header_12.php' , 't_head1');"><img src="elements/t_header_12n.png" style="width:100%;"></div>
</div>
<div class="col-12 col-lg-6 headers" style="padding:8px;">
<div class="col_div " style="cursor:pointer;   box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19); padding:3px 8px; " onclick="SetHeader('t_header_11.php' , 't_head1');"><img src="elements/t_header_11n.png" style="width:100%;"></div>
</div>
<div class="col-12 col-lg-6 headers" style="padding:8px;">
<div class="col_div " style="cursor:pointer;   box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19); padding:3px 8px; " onclick="SetHeader('t_header_10.php' , 't_head1');"><img src="elements/t_header_10n.png" style="width:100%;"></div>
</div>
<div class="col-12 col-lg-6 headers" style="padding:8px;">
<div class="col_div " style="cursor:pointer;   box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19); padding:3px 8px; " onclick="SetHeader('t_header_8.php' , 't_head1');"><img src="elements/t_header_8n.png" style="width:100%;"></div>
</div>
<div class="col-12 col-lg-6 headers" style="padding:8px;">
<div class="col_div " style="cursor:pointer;   box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19); padding:3px 8px; " onclick="SetHeader('t_header_7.php' , 't_head1');"><img src="elements/t_header_7n.png" style="width:100%;"></div>
</div>
<div class="col-12 col-lg-6 headers" style="padding:8px;">
<div class="col_div " style="cursor:pointer;   box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19); padding:3px 8px; " onclick="SetHeader('t_header_6.php' , 't_head1');"><img src="elements/t_header_6n.png" style="width:100%;"></div>
</div>
<div class="col-12 col-lg-6 headers" style="padding:8px;">
<div class="col_div " style="cursor:pointer;   box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19); padding:3px 8px; " onclick="SetHeader('t_header_5.php' , 't_head1');"><img src="elements/t_header_5n.png" style="width:100%;"></div>
</div>

</div>
</div>



</div>
	  </div>
	    <div class="tabPanel1">  
			<div class="row"  id="Header_styles" style="width:100%; background-color:#f0f1f2; margin:0px; padding:0px;">

<div class="col-12 col-lg-6 headers" style="padding:8px;">
<div class="col_div " style="cursor:pointer;  padding:3px 8px; box-shadow: 5px 5px 5px rgba(120, 120, 120, 0.4); " onclick="SetHeader('t2_header_17.php' , 't_head1');"><img src="elements/t2_header_17.png" style="width:100%;"></div>
</div>
<div class="col-12 col-lg-6 headers" style="padding:8px;">
<div class="col_div " style="cursor:pointer;  padding:3px 8px; box-shadow: 5px 5px 5px rgba(120, 120, 120, 0.4); " onclick="SetHeader('t2_header_16.php' , 't_head1');"><img src="elements/t2_header_16.png" style="width:100%;"></div>
</div>
<div class="col-12 col-lg-6 headers" style="padding:8px;">
<div class="col_div " style="cursor:pointer;  padding:3px 8px; box-shadow: 5px 5px 5px rgba(120, 120, 120, 0.4); " onclick="SetHeader('t2_header_15.php' , 't_head1');"><img src="elements/t2_header_15.png" style="width:100%;"></div>
</div>
<div class="col-12 col-lg-6 headers" style="padding:8px;">
<div class="col_div " style="cursor:pointer;  padding:3px 8px; box-shadow: 5px 5px 5px rgba(120, 120, 120, 0.4); " onclick="SetHeader('t2_header_14.php' , 't_head1');"><img src="elements/t2_header_14.png" style="width:100%;"></div>
</div>
<div class="col-12 col-lg-6 headers" style="padding:8px;">
<div class="col_div " style="cursor:pointer;  padding:3px 8px; box-shadow: 5px 5px 5px rgba(120, 120, 120, 0.4); " onclick="SetHeader('t2_header_13.php' , 't_head1');"><img src="elements/t2_header_13.png" style="width:100%;"></div>
</div>
<div class="col-12 col-lg-6 headers" style="padding:8px;">
<div class="col_div " style="cursor:pointer;  padding:3px 8px; box-shadow: 5px 5px 5px rgba(120, 120, 120, 0.4); " onclick="SetHeader('t2_header_12.php' , 't_head1');"><img src="elements/t2_header_12.png" style="width:100%;"></div>
</div>
<div class="col-12 col-lg-6 headers" style="padding:8px;">
<div class="col_div " style="cursor:pointer;  padding:3px 8px; box-shadow: 5px 5px 5px rgba(120, 120, 120, 0.4); " onclick="SetHeader('t2_header_11.php' , 't_head1');"><img src="elements/t2_header_11.png" style="width:100%;"></div>
</div>
<div class="col-12 col-lg-6 headers" style="padding:8px;">
<div class="col_div " style="cursor:pointer;  padding:3px 8px; box-shadow: 5px 5px 5px rgba(120, 120, 120, 0.4); " onclick="SetHeader('t2_header_10.php' , 't_head1');"><img src="elements/t2_header_10.png" style="width:100%;"></div>
</div>
<div class="col-12 col-lg-6 headers" style="padding:8px;">
<div class="col_div " style="cursor:pointer;  padding:3px 8px; box-shadow: 5px 5px 5px rgba(120, 120, 120, 0.4); " onclick="SetHeader('t2_header_9.php' , 't_head1');"><img src="elements/t2_header_9.png" style="width:100%;"></div>
</div>
<div class="col-12 col-lg-6 headers" style="padding:8px;">
<div class="col_div " style="cursor:pointer;  padding:3px 8px; box-shadow: 5px 5px 5px rgba(120, 120, 120, 0.4); " onclick="SetHeader('t2_header_8.php' , 't_head1');"><img src="elements/t2_header_8.png" style="width:100%;"></div>
</div>
<div class="col-12 col-lg-6 headers" style="padding:8px;">
<div class="col_div " style="cursor:pointer;  padding:3px 8px; box-shadow: 5px 5px 5px rgba(120, 120, 120, 0.4); " onclick="SetHeader('t2_header_7.php' , 't_head1');"><img src="elements/t2_header_7.png" style="width:100%;"></div>
</div>
<div class="col-12 col-lg-6 headers" style="padding:8px;">
<div class="col_div " style="cursor:pointer;  padding:3px 8px; box-shadow: 5px 5px 5px rgba(120, 120, 120, 0.4); " onclick="SetHeader('t2_header_6.php' , 't_head1');"><img src="elements/t2_header_6.png" style="width:100%;"></div>
</div>
<div class="col-12 col-lg-6 headers" style="padding:8px;">
<div class="col_div " style="cursor:pointer;  padding:3px 8px; box-shadow: 5px 5px 5px rgba(120, 120, 120, 0.4); " onclick="SetHeader('t2_header_5.php' , 't_head1');"><img src="elements/t2_header_5.png" style="width:100%;"></div>
</div>
<div class="col-12 col-lg-6 headers" style="padding:8px;">
<div class="col_div " style="cursor:pointer;  padding:3px 8px; box-shadow: 5px 5px 5px rgba(120, 120, 120, 0.4); " onclick="SetHeader('t2_header_4.php' , 't_head1');"><img src="elements/t2_header_4.png" style="width:100%;"></div>
</div>
<div class="col-12 col-lg-6 headers" style="padding:8px;">
<div class="col_div " style="cursor:pointer;  padding:3px 8px; box-shadow: 5px 5px 5px rgba(120, 120, 120, 0.4); " onclick="SetHeader('t2_header_3.php' , 't_head1');"><img src="elements/t2_header_3.png" style="width:100%;"></div>
</div>
<div class="col-12 col-lg-6 headers" style="padding:8px;">
<div class="col_div " style="cursor:pointer;  padding:3px 8px; box-shadow: 5px 5px 5px rgba(120, 120, 120, 0.4); " onclick="SetHeader('t2_header_2.php' , 't_head1');"><img src="elements/t2_header_2.png" style="width:100%;"></div>
</div>
<div class="col-12 col-lg-6 headers" style="padding:8px;">
<div class="col_div " style="cursor:pointer;  padding:3px 8px; box-shadow: 5px 5px 5px rgba(120, 120, 120, 0.4); " onclick="SetHeader('t2_header_1.php' , 't_head1');"><img src="elements/t2_header_1.png" style="width:100%;"></div>
</div>

</div>
	  </div>
	   <div class="tabPanel1">  
		
				      <div id=""  style="  max-width:100%;   overflow:auto;">
<table class="th_col" style=" "><tr>




<td> <div onclick="T_ColChange('eb4034','fff'); " style=" padding:0px;" ><label  style="width:70px; height:70px; border-radius:4px;  position:relative; background-color:#eb4034; cursor:pointer; "><label  style="width:10px; height:10px; top:2px; right:2px; position:absolute; background-color:#fff; cursor:pointer; "></label></label></div> </td>
<td> <div onclick="T_ColChange('01353b','fff'); " style=" padding:0px;" ><label  style="width:70px; height:70px; border-radius:4px;  position:relative; background-color:#01353b; cursor:pointer; "><label  style="width:10px; height:10px; top:2px; right:2px; position:absolute; background-color:#fff; cursor:pointer; "></label></label></div> </td>
<td> <div onclick="T_ColChange('014d8f','fff'); " style=" padding:0px;" ><label  style="width:70px; height:70px; border-radius:4px;  position:relative; background-color:#014d8f; cursor:pointer; "><label  style="width:10px; height:10px; top:2px; right:2px; position:absolute; background-color:#fff; cursor:pointer; "></label></label></div> </td>
<td> <div onclick="T_ColChange('58287a','fff'); " style=" padding:0px;" ><label  style="width:70px; height:70px; border-radius:4px;  position:relative; background-color:#58287a; cursor:pointer; "><label  style="width:10px; height:10px; top:2px; right:2px; position:absolute; background-color:#fff; cursor:pointer; "></label></label></div> </td>

<td> <div onclick="T_ColChange('b400d4','fff'); " style=" padding:0px;" ><label  style="width:70px; height:70px; border-radius:4px;  position:relative; background-color:#b400d4; cursor:pointer; "><label  style="width:10px; height:10px; top:2px; right:2px; position:absolute; background-color:#fff; cursor:pointer; "></label></label></div> </td>
<td> <div onclick="T_ColChange('530461','fff'); " style=" padding:0px;" ><label  style="width:70px; height:70px; border-radius:4px;  position:relative; background-color:#530461; cursor:pointer; "><label  style="width:10px; height:10px; top:2px; right:2px; position:absolute; background-color:#fff; cursor:pointer; "></label></label></div> </td>
<td> <div onclick="T_ColChange('d900bc','fff'); " style=" padding:0px;" ><label  style="width:70px; height:70px; border-radius:4px;  position:relative; background-color:#d900bc; cursor:pointer; "><label  style="width:10px; height:10px; top:2px; right:2px; position:absolute; background-color:#fff; cursor:pointer; "></label></label></div> </td>
<td> <div onclick="T_ColChange('738256','fff'); " style=" padding:0px;" ><label  style="width:70px; height:70px; border-radius:4px;  position:relative; background-color:#738256; cursor:pointer; "><label  style="width:10px; height:10px; top:2px; right:2px; position:absolute; background-color:#fff; cursor:pointer; "></label></label></div> </td>

<td> <div onclick="T_ColChange('000','fff'); " style=" padding:0px;" ><label  style="width:70px; height:70px; border-radius:4px;  position:relative; background-color:#000; cursor:pointer; "><label  style="width:10px; height:10px; top:2px; right:2px; position:absolute; background-color:#fff; cursor:pointer; "></label></label></div> </td>
<td> <div onclick="T_ColChange('ed6205','fff'); " style=" padding:0px;" ><label  style="width:70px; height:70px; border-radius:4px;  position:relative; background-color:#ed6205; cursor:pointer; "><label  style="width:10px; height:10px; top:2px; right:2px; position:absolute; background-color:#fff; cursor:pointer; "></label></label></div> </td>
<td> <div onclick="T_ColChange('0482b8','fff'); " style=" padding:0px;" ><label  style="width:70px; height:70px; border-radius:4px;  position:relative; background-color:#0482b8; cursor:pointer; "><label  style="width:10px; height:10px; top:2px; right:2px; position:absolute; background-color:#fff; cursor:pointer; "></label></label></div> </td>
<td> <div onclick="T_ColChange('f7f1c6','000'); " style=" padding:0px;" ><label  style="width:70px; height:70px; border-radius:4px;  position:relative; background-color:#f7f1c6; cursor:pointer; "><label  style="width:10px; height:10px; top:2px; right:2px; position:absolute; background-color:#000; cursor:pointer; "></label></label></div> </td>
<td> <div onclick="T_ColChange('4db052','fff'); " style=" padding:0px;" ><label  style="width:70px; height:70px; border-radius:4px;  position:relative; background-color:#4db052; cursor:pointer; "><label  style="width:10px; height:10px; top:2px; right:2px; position:absolute; background-color:#fff; cursor:pointer; "></label></label></div> </td>
<td> <div onclick="T_ColChange('037580','fff'); " style=" padding:0px;" ><label  style="width:70px; height:70px; border-radius:4px;  position:relative; background-color:#037580; cursor:pointer; "><label  style="width:10px; height:10px; top:2px; right:2px; position:absolute; background-color:#fff; cursor:pointer; "></label></label></div> </td>

<td> <div onclick="T_ColChange('fab70f','000'); " style=" padding:0px;" ><label  style="width:70px; height:70px; border-radius:4px;  position:relative; background-color:#fab70f; cursor:pointer; "><label  style="width:10px; height:10px; top:2px; right:2px; position:absolute; background-color:#000; cursor:pointer; "></label></label></div> </td>

</tr></table>

				
				
</div> 
	  </div>
	  </div>
	
	
	</div>
	</div>













 <div id="user_100" style="text-align:left; display:none; margin-top:7px; margin-bottom:7px; ">
                        <label  for="check_user_100" class="radio-button" style="font-weight:bold; border:1px solid #000; padding:5px; ">
                           <input type="checkbox" value="yes"  onclick="Checkbox1(this.value)"  id="check_user_100" required spellcheck="false">
                           <label for="check_user_100"  style="  cursor:pointer; font-size:18px;" id="auser_100" >Header Text</label>
                           </label>
                        </div>
<style>
.headers {
	padding:4px;
	margin:0px;
}



</style>


 <div class=" " id = "" style=" background-color:#fff;  	">
				
			
				   
				  	   
					   
				<script>
				
				   function T_ColChange(b,f){
											  
										var b_color = document.getElementsByClassName('b_color'); // get all elements
										var f_color = document.getElementsByClassName('f_color'); // get all elements
										var bc_color = document.getElementsByClassName('bc_color'); // get all elements

	                                    for(var i = 0; i < b_color.length; i++){
	                                 	b_color[i].style.backgroundColor = "#"+b;
										b_color[i].style.backgroundImage = "none";
										
										
	                                     }
										  for(var i = 0; i < f_color.length; i++){
	                                 	f_color[i].style.color = "#"+f;
	                                     }
										 
										   for(var i = 0; i < f_color.length; i++){
	                                 	bc_color[i].style.color = "#"+b;
	                                     }
										 
											  
										  }
										  
					   function T_ColChange_sub(b,f){
											 
										var b_color = document.getElementsByClassName('sub_b_color'); // get all elements
										var f_color = document.getElementsByClassName('sub_f_color'); // get all elements
										var bc_color = document.getElementsByClassName('sub_bc_color'); // get all elements

	                                    for(var i = 0; i < b_color.length; i++){
	                                 	b_color[i].style.backgroundColor = "#"+b;
										b_color[i].style.backgroundImage = "none";
										
										
	                                     }
										  for(var i = 0; i < f_color.length; i++){
	                                 	f_color[i].style.color = "#"+f;
	                                     }
										 
										   for(var i = 0; i < f_color.length; i++){
	                                 	bc_color[i].style.color = "#"+b;
	                                     }
										 
											  
										  }
	

</script>				
					   
				<style>
.th_col td {
	padding-right:10px;
	
	
}

</style>		   

				   
				   </div>
					  
					  

</div>

    <div class="tabPanel">  
	  
<div class="row"  id="Header_styles" style="width:100%;  margin:0px; padding:0px;">
<div class="col-12 col-lg-12 " style="margin:0px; padding:0px;">









   <div id=""  style="  max-width:100%;   overflow:auto;">
<table class="th_col" style=" "><tr>
<td> <div onclick="T_ColChange_sub('eb4034','fff'); " style=" padding:0px;" ><label  style="width:70px; height:70px; border-radius:4px;  position:relative; background-color:#eb4034; cursor:pointer; "><label  style="width:10px; height:10px; top:2px; right:2px; position:absolute; background-color:#fff; cursor:pointer; "></label></label></div> </td>
<td> <div onclick="T_ColChange_sub('01353b','fff'); " style=" padding:0px;" ><label  style="width:70px; height:70px; border-radius:4px;  position:relative; background-color:#01353b; cursor:pointer; "><label  style="width:10px; height:10px; top:2px; right:2px; position:absolute; background-color:#fff; cursor:pointer; "></label></label></div> </td>
<td> <div onclick="T_ColChange_sub('014d8f','fff'); " style=" padding:0px;" ><label  style="width:70px; height:70px; border-radius:4px;  position:relative; background-color:#014d8f; cursor:pointer; "><label  style="width:10px; height:10px; top:2px; right:2px; position:absolute; background-color:#fff; cursor:pointer; "></label></label></div> </td>
<td> <div onclick="T_ColChange_sub('58287a','fff'); " style=" padding:0px;" ><label  style="width:70px; height:70px; border-radius:4px;  position:relative; background-color:#58287a; cursor:pointer; "><label  style="width:10px; height:10px; top:2px; right:2px; position:absolute; background-color:#fff; cursor:pointer; "></label></label></div> </td>

<td> <div onclick="T_ColChange_sub('b400d4','fff'); " style=" padding:0px;" ><label  style="width:70px; height:70px; border-radius:4px;  position:relative; background-color:#b400d4; cursor:pointer; "><label  style="width:10px; height:10px; top:2px; right:2px; position:absolute; background-color:#fff; cursor:pointer; "></label></label></div> </td>
<td> <div onclick="T_ColChange_sub('530461','fff'); " style=" padding:0px;" ><label  style="width:70px; height:70px; border-radius:4px;  position:relative; background-color:#530461; cursor:pointer; "><label  style="width:10px; height:10px; top:2px; right:2px; position:absolute; background-color:#fff; cursor:pointer; "></label></label></div> </td>
<td> <div onclick="T_ColChange_sub('d900bc','fff'); " style=" padding:0px;" ><label  style="width:70px; height:70px; border-radius:4px;  position:relative; background-color:#d900bc; cursor:pointer; "><label  style="width:10px; height:10px; top:2px; right:2px; position:absolute; background-color:#fff; cursor:pointer; "></label></label></div> </td>
<td> <div onclick="T_ColChange_sub('738256','fff'); " style=" padding:0px;" ><label  style="width:70px; height:70px; border-radius:4px;  position:relative; background-color:#738256; cursor:pointer; "><label  style="width:10px; height:10px; top:2px; right:2px; position:absolute; background-color:#fff; cursor:pointer; "></label></label></div> </td>

<td> <div onclick="T_ColChange_sub('000','fff'); " style=" padding:0px;" ><label  style="width:70px; height:70px; border-radius:4px;  position:relative; background-color:#000; cursor:pointer; "><label  style="width:10px; height:10px; top:2px; right:2px; position:absolute; background-color:#fff; cursor:pointer; "></label></label></div> </td>
<td> <div onclick="T_ColChange_sub('ed6205','fff'); " style=" padding:0px;" ><label  style="width:70px; height:70px; border-radius:4px;  position:relative; background-color:#ed6205; cursor:pointer; "><label  style="width:10px; height:10px; top:2px; right:2px; position:absolute; background-color:#fff; cursor:pointer; "></label></label></div> </td>
<td> <div onclick="T_ColChange_sub('0482b8','fff'); " style=" padding:0px;" ><label  style="width:70px; height:70px; border-radius:4px;  position:relative; background-color:#0482b8; cursor:pointer; "><label  style="width:10px; height:10px; top:2px; right:2px; position:absolute; background-color:#fff; cursor:pointer; "></label></label></div> </td>
<td> <div onclick="T_ColChange_sub('f7f1c6','000'); " style=" padding:0px;" ><label  style="width:70px; height:70px; border-radius:4px;  position:relative; background-color:#f7f1c6; cursor:pointer; "><label  style="width:10px; height:10px; top:2px; right:2px; position:absolute; background-color:#000; cursor:pointer; "></label></label></div> </td>
<td> <div onclick="T_ColChange_sub('4db052','fff'); " style=" padding:0px;" ><label  style="width:70px; height:70px; border-radius:4px;  position:relative; background-color:#4db052; cursor:pointer; "><label  style="width:10px; height:10px; top:2px; right:2px; position:absolute; background-color:#fff; cursor:pointer; "></label></label></div> </td>
<td> <div onclick="T_ColChange_sub('037580','fff'); " style=" padding:0px;" ><label  style="width:70px; height:70px; border-radius:4px;  position:relative; background-color:#037580; cursor:pointer; "><label  style="width:10px; height:10px; top:2px; right:2px; position:absolute; background-color:#fff; cursor:pointer; "></label></label></div> </td>
<td> <div onclick="T_ColChange_sub('fab70f','000'); " style=" padding:0px;" ><label  style="width:70px; height:70px; border-radius:4px;  position:relative; background-color:#fab70f; cursor:pointer; "><label  style="width:10px; height:10px; top:2px; right:2px; position:absolute; background-color:#000; cursor:pointer; "></label></label></div> </td>
</tr></table>			
</div> 






<script>

function Remove_sub(){
	document.getElementById('b_header').innerHTML = '';
	document.getElementById('removesub_btn').style.display = "none";
}
function Remove_sub_show(a,b){
	
	document.getElementById('removesub_btn').style.display = "block";
	SetHeader(a,b);
}

</script>






<center>

<label id="removesub_btn" onclick="Remove_sub();" style="font-size:18px; display:none; cursor:pointer; margin:5px; border:1px solid #555; padding:8px; "><i class="fa fa-close"> </i> Remove Sub Header</label>
</center>

</div>
<div class="col-12 col-lg-6 headers">
<div class="col_div " style="cursor:pointer;  padding:3px 8px; box-shadow: 5px 5px 5px rgba(120, 120, 120, 0.4);  " onclick="Remove_sub_show('sub_header_8.php' , 'b_header')"><img src="elements/sub_header_8.png" style="width:100%;"></div>
<br>
</div>
<div class="col-12 col-lg-6 headers">
<div class="col_div " style="cursor:pointer;  padding:3px 8px; box-shadow: 5px 5px 5px rgba(120, 120, 120, 0.4);  " onclick="Remove_sub_show('sub_header_7.php' , 'b_header')"><img src="elements/sub_header_7.png" style="width:100%;"></div>
<br>
</div>
<div class="col-12 col-lg-6 headers">
<div class="col_div " style="cursor:pointer;  padding:3px 8px; box-shadow: 5px 5px 5px rgba(120, 120, 120, 0.4);  " onclick="Remove_sub_show('sub_header_6.php' , 'b_header')"><img src="elements/sub_header_6.png" style="width:100%;"></div>
<br>
</div>
<div class="col-12 col-lg-6 headers">
<div class="col_div " style="cursor:pointer;  padding:3px 8px; box-shadow: 5px 5px 5px rgba(120, 120, 120, 0.4);  " onclick="Remove_sub_show('sub_header_5.php' , 'b_header')"><img src="elements/sub_header_5.png" style="width:100%;"></div>
<br>
</div>
<div class="col-12 col-lg-6 headers">
<div class="col_div " style="cursor:pointer;  padding:3px 8px; box-shadow: 5px 5px 5px rgba(120, 120, 120, 0.4);  " onclick="Remove_sub_show('sub_header_4.php' , 'b_header')"><img src="elements/sub_header_4.png" style="width:100%;"></div>
<br>
</div>
<div class="col-12 col-lg-6 headers">
<div class="col_div " style="cursor:pointer;  padding:3px 8px; box-shadow: 5px 5px 5px rgba(120, 120, 120, 0.4);  " onclick="Remove_sub_show('sub_header_3.php' , 'b_header')"><img src="elements/sub_header_3.png" style="width:100%;"></div>
<br>
</div>
<div class="col-12 col-lg-6 headers">
<div class="col_div " style="cursor:pointer;  padding:3px 8px; box-shadow: 5px 5px 5px rgba(120, 120, 120, 0.4);  " onclick="Remove_sub_show('sub_header_2.php' , 'b_header')"><img src="elements/sub_header_2.png" style="width:100%;"></div>
<br>
</div>
<div class="col-12 col-lg-6 headers">
<div class="col_div " style="cursor:pointer;  padding:3px 8px; box-shadow: 5px 5px 5px rgba(120, 120, 120, 0.4);  " onclick="Remove_sub_show('sub_header_1.php' , 'b_header')"><img src="elements/sub_header_1.png" style="width:100%;"></div>
<br>
</div>






</div>
</div>


	    <div class="tabPanel" style="height:100%;  ">
	
	
	
	 
<script>
function Set_border(ty,id){
	
		var d = document.getElementById('main_col_id').value;
		if(ty=='l'){
			
			if(!document.getElementById(d).style.borderLeft){
		document.getElementById(d).style.borderLeft = '0.5px solid #000';
		document.getElementById(d).style.paddingLeft = '2px';
		document.getElementById(id).style.backgroundColor  = '#f7ad8d';
		
		
		
		
			}else{
		document.getElementById(d).style.borderLeft = '';
		document.getElementById(d).style.paddingLeft = '0px';
		document.getElementById(id).style.backgroundColor  = '#faded2';
				
			}
		}
			if(ty=='r'){
			
			if(!document.getElementById(d).style.borderRight){
		document.getElementById(d).style.borderRight = '0.5px solid #000';
		document.getElementById(d).style.paddingRight = '2px';
		document.getElementById(id).style.backgroundColor  = '#f7ad8d';
			}else{
		document.getElementById(d).style.borderRight = '';
		document.getElementById(d).style.paddingRight = '0px';
		document.getElementById(id).style.backgroundColor  = '#faded2';
				
			}
		}
				if(ty=='t'){
			
			if(!document.getElementById(d).style.borderTop){
		document.getElementById(d).style.borderTop = '0.5px solid #000';
		document.getElementById(d).style.paddingTop = '2px';
		document.getElementById(id).style.backgroundColor  = '#f7ad8d';
			}else{
		document.getElementById(d).style.borderTop = '';
		document.getElementById(d).style.paddingTop = '0px';
		document.getElementById(id).style.backgroundColor  = '#faded2';
				
			}
		}
			if(ty=='b'){
			
			if(!document.getElementById(d).style.borderBottom){
		document.getElementById(d).style.borderBottom = '0.5px solid #000';
		document.getElementById(d).style.paddingBottom = '2px';
		document.getElementById(id).style.backgroundColor  = '#f7ad8d';
			}else{
		document.getElementById(d).style.borderBottom = '';
		document.getElementById(d).style.paddingBottom = '0px';
		document.getElementById(id).style.backgroundColor  = '#faded2';
				
			}
		}
		
		
}

</script>











<div style="display:flex;  flex-direction: column; height:100%;">


<div>
   <div id="adapter" class="" style=" max-width:100%;   overflow:auto; margin:0px;  padding:0px; ">
 
<table style="width:100%; margin-top:2px;" id="tab_logic4">
  
</table>
</div>

<div style="text-align:center;   ">
<label onclick="openSut(1,1);" style="   font-size:14px; background: rgb(1,59,191);
background: linear-gradient(90deg, rgba(1,59,191,1) 49%, rgba(37,51,111,1) 97%); font-weight:bold; color:#fff; cursor:pointer; font-size:12px; padding:8px; border-radius:4px;"><i class="fa fa-plus"></i> Add New Row</label>

	
	

</div>
</div>
<div style="flex:1;   overflow:auto;  ">
 
</div>
</div>
 









	
	</div>

    <div class="tabPanel">
	
	
	 <div id="user_101" style="text-align:left; display:none; margin-top:7px; margin-bottom:7px; ">
                        <label  for="check_user_101" class="radio-button" style="font-weight:bold; border:1px solid #000; padding:5px; ">
                           <input type="checkbox" value="yes"  onclick="Checkbox1(this.value)"  id="check_user_101" required spellcheck="false">
                           <label for="check_user_101"  style="  cursor:pointer; font-size:18px;" id="auser_101" >Header Text</label>
                           </label>
                        </div>




	

	

	
	</div>
    <div class="tabPanel">
	
	  <div class="row" style="width:100%; font-weight:bold; margin:0px; padding:2px;">
	  	   <div class="col-12" style="font-size:12px; padding:3px;  margin:0px; ">
Footer Designs
</div>
	 
	 <div class="col-12 col-lg-6 headers">
<div class="col_div " style="cursor:pointer;  padding:3px 8px; " onclick="SetHeader('f_footer_1.php' , 'footer_style');"><img src="elements/f_footer_1.png" style="width:100%;"></div>
</div>
<div class="col-12 col-lg-6 headers">
<div class="col_div " style="cursor:pointer;  padding:3px 8px; " onclick="SetHeader('f_footer_2.php' , 'footer_style');"><img src="elements/f_footer_2.png" style="width:100%;"></div>
</div>
<div class="col-12 col-lg-6 headers">
<div class="col_div " style="cursor:pointer;  padding:3px 8px; " onclick="SetHeader('f_footer_3.php' , 'footer_style');"><img src="elements/f_footer_3.png" style="width:100%;"></div>
</div>
<div class="col-12 col-lg-6 headers">
<div class="col_div " style="cursor:pointer;  padding:3px 8px; " onclick="SetHeader('f_footer_4.php' , 'footer_style');"><img src="elements/f_footer_4.png" style="width:100%;"></div>
</div>
<div class="col-12 col-lg-6 headers">
<div class="col_div " style="cursor:pointer;  padding:3px 8px; " onclick="SetHeader('f_footer_5.php' , 'footer_style');"><img src="elements/f_footer_5.png" style="width:100%;"></div>
</div>
<div class="col-12 col-lg-6 headers">
<div class="col_div " style="cursor:pointer;  padding:3px 8px; " onclick="SetHeader('f_footer_6.php' , 'footer_style');"><img src="elements/f_footer_6.png" style="width:100%;"></div>
</div>


	 </div>
	</div>
	
	
	
	
	  <div class="tabPanel">
	 	  
	  
	  
	  <div class="row" style="width:100%; font-weight:bold; margin:0px; padding:2px;">
	  	   <div class="col-12" style="font-size:12px; padding:3px;  margin:0px; ">
		   
		   <style>
		   
		 
		   .b_set{
			   font-size:12px;
			   border-radius:2px;
			   margin-left:10px;
			   cursor:pointer;
			   width:30px;
			   height:25px;
 			   
		   }
		   
		   
		   
		   
		   .font_show {
	
	cursor:pointer;
}

.font_show_div table td {
	white-space: nowrap;
	padding-right:15px;
}

.font_show_div2 table td {
	
	padding-right:15px;
}

		   .font_show_div table td label {
	background-color:#f5f5f5; 
	font-size:18px; 
	 font-weight:normal;
	border-radius:10px; 
	padding:4px 10px;
}


  .font_show_div2 table td label {
	  font-weight:normal;
	background-color:#f5f5f5; 
	border-radius:10px; 
	width:190px;
	height:130px;
	  display: flex;
  justify-content: center;
  align-items: center;
  text-align:center;
	font-size:12px;
	padding:4px 10px;
}
 .font_show_div2ff table td label {
	  font-weight:normal;
	background-color:#f5f5f5; 
	border-radius:10px; 
	width:190px;
	height:100px;
	  display: flex;
  justify-content: center;
  align-items: center;
  text-align:center;
	font-size:12px;
	padding:4px 10px;
}

		   </style>
			   <style>

@import url('https://fonts.googleapis.com/css2?family=Akaya+Telivigala&family=Akshar:wght@500&family=Baloo+2:wght@600&family=Biryani:wght@700&family=Eczar&family=Gidugu&family=Hind+Vadodara:wght@600&family=Martel:wght@600&family=Mukta+Vaani:wght@500&family=Noto+Sans+Devanagari&family=Noto+Sans+Telugu&family=Noto+Serif+Gujarati:wght@800&family=Palanquin:wght@700&family=Rajdhani:wght@500&family=Ramabhadra&family=Sahitya&family=Sura&family=Teko:wght@500&family=Tenali+Ramakrishna&family=Timmana&family=Tiro+Devanagari+Hindi&family=Tiro+Devanagari+Marathi&family=Tiro+Devanagari+Sanskrit&display=swap');




<!--

@import url('https://fonts.googleapis.com/css2?family=Akshar:wght@500&family=Baloo+2:wght@600&family=Biryani:wght@700&family=Eczar&family=Hind+Vadodara:wght@600&family=Martel:wght@600&family=Mukta+Vaani:wght@500&family=Noto+Sans+Devanagari&family=Noto+Serif+Gujarati:wght@800&family=Palanquin:wght@700&family=Rajdhani:wght@500&family=Sahitya&family=Sura&family=Teko:wght@500&family=Tiro+Devanagari+Hindi&family=Tiro+Devanagari+Marathi&family=Tiro+Devanagari+Sanskrit&display=swap');







font-family: 'Akshar', sans-serif;
font-family: 'Tiro Devanagari Hindi', serif;
font-family: 'Sahitya', serif;
font-family: 'Teko', sans-serif;
font-family: 'Martel', serif;
font-family: 'Baloo 2', cursive;
font-family: 'Palanquin', sans-serif;
font-family: 'Akshar', sans-serif;
font-family: 'Baloo 2', cursive;
font-family: 'Eczar', serif;
font-family: 'Martel', serif;
font-family: 'Noto Sans Devanagari', sans-serif;
font-family: 'Palanquin', sans-serif;
font-family: 'Rajdhani', sans-serif;
font-family: 'Sahitya', serif;
font-family: 'Teko', sans-serif;
font-family: 'Tiro Devanagari Hindi', serif;
font-family: 'Tiro Devanagari Marathi', serif;
font-family: 'Biryani', sans-serif;
font-family: 'Sura', serif;
font-family: 'Tiro Devanagari Sanskrit', serif;
font-family: 'Mukta Vaani', sans-serif;
font-family: 'Noto Serif Gujarati', serif;
font-family: 'Hind Vadodara', sans-serif;


font-family: 'Akaya Telivigala', cursive;
font-family: 'Noto Sans Telugu', sans-serif;
font-family: 'Ramabhadra', sans-serif;
font-family: 'Tenali Ramakrishna', sans-serif;
font-family: 'Timmana', sans-serif;
-->



</style>







<div class="tabContainerf">
    <div class="buttonContainerf">
	<div class="tab_scrollf">
	<table><tr>
        <td><button onclick="showPanelf(0,'#fcba03')">हिंदी </button></td>
	        <td><button onclick="showPanelf(1,'#fcba03')">ગુજરાતી </button></td>
			<td><button onclick="showPanelf(2,'#fcba03')">తెలుగు (Telgu) </button></td>
</tr>
	</table>
	</div>
	<div id="tabs_contentf">
	  <div class="tabPanelf">  
	  <br>
	 <label>Title Fonts</label>
		 
		 <div class="font_show_div" style="padding-bottom:5px; overflow:auto; max-width:100%;">
		 <table>
		 <tr>

		<td> <label class="font_show" id="f1" style="font-family: 'Akshar', sans-serif; " onclick='Change_font("f_title",this.id)'> आज की ताज़ा खबरें </label></td>
		<td><label class="font_show" id="f3" style="font-family: 'Sahitya', serif;" onclick='Change_font("f_title",this.id)'> आज की ताज़ा खबरें </label></td>
				<td><label class="font_show" id="f5" style="font-family: 'Teko', sans-serif;" onclick='Change_font("f_title",this.id)'> आज की ताज़ा खबरें </label></td>
       <td><label class="font_show" id="f6" style="font-family: 'Baloo 2', cursive;" onclick='Change_font("f_title",this.id)'> आज की ताज़ा खबरें </label></td>
	   <td><label class="font_show" id="f7" style="font-family: 'Palanquin', sans-serif;" onclick='Change_font("f_title",this.id)'> आज की ताज़ा खबरें </label></td>
	   <td><label class="font_show" id="f12" style="font-family: 'Biryani', sans-serif;" onclick='Change_font("f_title",this.id)'> आज की ताज़ा खबरें </label></td>
  </tr>
				 </table>
				 </div>
			 <br>
				 
			 <label>Description Fonts</label>
		 
		 <div class="font_show_div2" style="padding-bottom:5px; overflow:auto; max-width:100%;">
		 <table>
		 <tr>
		 
		 		<td> <label class="font_show" id="f101" style="font-family: 'Sura', serif;" onclick='Change_font("f_desc",this.id)'> समाचार नवीनतम घटनाओं और समसामयिक विषयों पर अद्यतन सूचनाओं को कहते हैं।</label></td>




		 		<td> <label class="font_show" id="f11" style="font-family: 'Tiro Devanagari Marathi', serif; " onclick='Change_font("f_desc",this.id)'> समाचार नवीनतम घटनाओं और समसामयिक विषयों पर अद्यतन सूचनाओं को कहते हैं।</label></td>

		<td> <label class="font_show" id="f3" style="font-family: 'Tiro Devanagari Hindi', serif; " onclick='Change_font("f_desc",this.id)'> समाचार नवीनतम घटनाओं और समसामयिक विषयों पर अद्यतन सूचनाओं को कहते हैं।</label></td>
		<td> <label class="font_show" id="f4" style="font-family: 'Martel', serif;"                 onclick='Change_font("f_desc",this.id)'> समाचार नवीनतम घटनाओं और समसामयिक विषयों पर अद्यतन सूचनाओं को कहते हैं।</label></td>
		<td> <label class="font_show" id="f7" style="font-family: 'Eczar', serif; " onclick='Change_font("f_desc",this.id)'>समाचार नवीनतम घटनाओं और समसामयिक विषयों पर अद्यतन सूचनाओं को कहते हैं ।</label></td>
		
				<td> <label class="font_show" id="f8" style="font-family: 'Noto Sans Devanagari', sans-serif; " onclick='Change_font("f_desc",this.id)'>समाचार नवीनतम घटनाओं और समसामयिक विषयों पर अद्यतन सूचनाओं को कहते हैं ।</label></td>
				<td> <label class="font_show" id="f10" style="font-family: 'Rajdhani', sans-serif; " onclick='Change_font("f_desc",this.id)'>समाचार नवीनतम घटनाओं और समसामयिक विषयों पर अद्यतन सूचनाओं को कहते हैं ।</label></td>

			</tr>
				 </table>
				 </div>
	 </div>
	  
	  
	  
	  
	  
	  
	  
	  
	    <div class="tabPanelf">  
		
		
		
		
		  <br>
	 <label>Title Fonts</label>
		 
		 <div class="font_show_div" style="padding-bottom:5px; overflow:auto; max-width:100%;">
		 <table>
		 <tr>
		<td> <label class="font_show" id="f13" style="font-family: 'Noto Serif Gujarati', serif; " onclick='Change_font("f_title",this.id)'> આજ કી તાઝા ખબરેં </label></td>
		
		<td> <label class="font_show" id="f14" style="font-family: 'Hind Vadodara', sans-serif;" onclick='Change_font("f_title",this.id)'> આજ કી તાઝા ખબરેં </label></td>









		</tr>
				 </table>
				 </div>
			 <br>
				 
			 <label>Description Fonts</label>
		 
		 <div class="font_show_div2" style="padding-bottom:5px; overflow:auto; max-width:100%;">
		 <table>
		 <tr>
		 		<td> <label class="font_show" id="f14" style="font-family: 'Mukta Vaani', sans-serif;" onclick='Change_font("f_desc",this.id)'>  સમાચાર તાજેતરની ઘટનાઓ અને વર્તમાન બાબતો પર અપડેટ કરેલી માહિતીનો સંદર્ભ આપે છે.</label></td>

	
			</tr>
				 </table>
				 </div>
				 
				 
				 
		</div>
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
			  <div class="tabPanelf">  
		  <br>
	 <label>Title Fonts</label>
		 
		 <div class="font_show_div" style="padding-bottom:5px; overflow:auto; max-width:100%;">
		 <table>
		 <tr>
		<td> <label class="font_show" id="f133" style="font-family: 'Akaya Telivigala', cursive; " onclick='Change_font("f_title",this.id)'>ఆజ్ కి తాజా కబురెన్  </label></td>
		
		<td> <label class="font_show" id="f144" style="font-family: 'Ramabhadra', sans-serif;" onclick='Change_font("f_title",this.id)'>ఆజ్ కి తాజా కబురెన్ </label></td>
		<td> <label class="font_show" id="f14g4" style="font-family: 'Tenali Ramakrishna', sans-serif;" onclick='Change_font("f_title",this.id)'> ఆజ్ కి తాజా కబురెన్ </label></td>

		<td> <label class="font_show" id="f14d4" style="font-family: 'Timmana', sans-serif;" onclick='Change_font("f_title",this.id)'>ఆజ్ కి తాజా కబురెన్ </label></td>
		<td> <label class="font_show" id="f14fd4" style="font-family: 'Noto Sans Telugu', sans-serif;" onclick='Change_font("f_title",this.id)'>ఆజ్ కి తాజా కబురెన్ </label></td>

</tr>
				 </table>
				 </div>
			 <br>
		 
			 <label>Description Fonts</label>
		 
		 <div class="font_show_div2" style="padding-bottom:5px; overflow:auto; max-width:100%;">
		 <table>
		 <tr>
		 		<td> <label class="font_show" id="f1b4" style="font-family: 'Akaya Telivigala', cursive;" onclick='Change_font("f_desc",this.id)'>  వార్తలు తాజా ఈవెంట్‌లు మరియు ప్రస్తుత అంశాలపై నవీకరించబడిన సమాచారాన్ని సూచిస్తాయి.</label></td>
		 		<td> <label class="font_show" id="f11b4" style="font-family: 'Ramabhadra', sans-serif;" onclick='Change_font("f_desc",this.id)'>  వార్తలు తాజా ఈవెంట్‌లు మరియు ప్రస్తుత అంశాలపై నవీకరించబడిన సమాచారాన్ని సూచిస్తాయి.</label></td>
		 		<td> <label class="font_show" id="f21b4" style="font-family: 'Tenali Ramakrishna', sans-serif;" onclick='Change_font("f_desc",this.id)'>  వార్తలు తాజా ఈవెంట్‌లు మరియు ప్రస్తుత అంశాలపై నవీకరించబడిన సమాచారాన్ని సూచిస్తాయి.</label></td>
		 		<td> <label class="font_show" id="f31b4" style="font-family: 'Timmana', sans-serif;" onclick='Change_font("f_desc",this.id)'>  వార్తలు తాజా ఈవెంట్‌లు మరియు ప్రస్తుత అంశాలపై నవీకరించబడిన సమాచారాన్ని సూచిస్తాయి.</label></td>
		 		<td> <label class="font_show" id="f41b4" style="font-family: 'Noto Sans Telugu', sans-serif;" onclick='Change_font("f_desc",this.id)'>  వార్తలు తాజా ఈవెంట్‌లు మరియు ప్రస్తుత అంశాలపై నవీకరించబడిన సమాచారాన్ని సూచిస్తాయి.</label></td>

	
			</tr>
				 </table>
				 </div>
				 
	</div>
	
	
	
	
	
	
	
	
	
	  </div>
	
	
	</div>
	</div>
 

 

 
<hr>


 

Page Height
</div>

	   
	  </div>
	  
	  
	  
	  
	  
	  </div>
	 
		</div>
</div>
</div>
 
</div>


</div></div>



<div class="epaper_export" style="height:100%; background-color:#545448; padding:30px;">
 <div style="height:100%;" class="sd">
 
 
 <div style="width:100%;">
 <center>
 <div style="margin-bottom:30px;  ">
 <table class="bv_tab" style=""><tr>
 <td>
<button id="s_btn11" style="background-color:#0ba369; border:none;" onclick="new_Sequence();">Arrange Page Sequence</button>
</td>
<td>
<button id="s_btn12" style="background-color:green; display:none;" onclick="Sequence();">Convert</button>
</td>
<td>
<button id="s_btn13" style="background-color:orange; display:none;" onclick="Reset_seq();">Reset</button>
</td>

<td>
<button id="s_btn14" style="background-color:red; display:none;" onclick="Cancell();"><i class="fa fa-times"></i></button>
</td>


</tr></table>
</div>
 



<table style="">


<tr id="f_ready"  >
<td  style="float:right; ">
<div class="sd "  onclick="getPDF();"  style=" cursor:pointer; width:250px; height:120px;	  box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2); z-index:0; color:#fff;  padding:5px;  font-size:32px; border:none; border-radius:5px; background-color:#1bab4d;  ">
<div style="font-size:26px;  "><i style="color:#fff;" class="fa fa-file-pdf-o" aria-hidden="true"></i><br><div style="font-size:14px;">Export</div>
	</div>
</div>
	
</td>

</tr>





<tr id="f_load" style="display:none;" >
<td  style="float:right; ">
<div class="sd "   style=" cursor:pointer; width:250px; height:120px;	  box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2); z-index:0; color:#fff;  padding:5px;  font-size:32px; border:none; border-radius:5px; background-color:#fff;  ">

	<center><span><img src="<?= base_url('uploads/icon/loading.gif'); ?>"  style="width:35px; height:35px;"></span></center>


</div>
	
</td>

</tr>



<tr id="f_down"  style="display:none;" >
<td onclick=" "  style="float:right; ">
<div class="sd " id="pointerblock" onclick="topFunction(); Con_down();"  style=" cursor:pointer; width:250px; height:120px;	  box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2); z-index:0; color:#000;  padding:5px;  font-size:32px; border:none; border-radius:5px; background-color:#fff;  ">
<div style="font-size:26px;  "><img src="img2/pdf_down.png" style="height:70px;"><br><div style="font-size:14px; font-weight:bold;">Download</div>
	<center><span><img src="<?= base_url('uploads/icon/loading.gif'); ?>" id="pdf_load" style="width:15px; display:none; height:15px;"></span></center>
	</div>
</div>
	
</td>

</tr>




	<tr>
	<td style="padding:10px;">
</td>

</tr>


  <tr>
  <td onclick="cancel_Export();" style="float:right;">
 <div class="sd"   style=" font-weight:bold; cursor:pointer; width:250px;  	  box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2); z-index:0; color:#fff;  padding:5px;  font-size:20px; border:none; border-radius:5px;   background-color:red;  ">
	 <i class="fa fa-angle-left"></i> &nbsp; Back
	</div>
  </td>
  </tr>
  
  
  
 


</table>
 </center> </div> </div>
</div>
</div>
</div>



</div>
<script>
  function zoomImage(event) {
    const image = document.getElementById("zoomable-image");
    
    const deltaY = event.deltaY;
    const scaleIncrement = 0.1;
    
    // Check if Ctrl key is pressed
    if (event.ctrlKey) {
      event.preventDefault();
      let currentScale = getComputedStyle(image).transform;
      currentScale = currentScale === 'none' ? 1 : parseFloat(currentScale.split(', ')[3]);
      
      let newScale = deltaY > 0 ? currentScale - scaleIncrement : currentScale + scaleIncrement;
      
      if (newScale < 0.1) {
        newScale = 0.1;
      } else if (newScale > 3) {
        newScale = 3;
      }
      
      image.style.transform = `scale(${newScale})`;
    }
  }
</script>

</body>
</html>


</div>
 

</div>


<div class="sidenav" style="background-color:#fff; width:0px;" id="myProfile"  >


</div>



				 
</div>
					
</div>








<script>

$(function(){
  $(window).scroll(function(){

 //document.getElementById("side_btn").style.display = "none";

  });
});

function Paste(id , here , type){

 setTimeout(function() {
	 
	 
 var length = document.getElementById(id).value;
  document.getElementById(here).innerHTML = length;

      
		
		
		
		
}


</script>


<input type="text" id="fetch_id" style="display:none;" value="">
<input type="file" class="" id="selecta"  onChange="Select_img(this)" style="display:none;" accept="image">

</body>

</html>














	<script type="text/javascript">
	 var eps = "972579375";
	 
 if(eps != ""){

  $.ajax({
				url:'epaper_details.php',
				type:"POST",
				data:{ep_id:eps},
				success:function(data){
					
 		 	 	var getData = $.parseJSON(data);
                  
				var pagee = getData.t_code;
				var ade = getData.a_code;
				var idse = eps;
				var pide = getData.t_id;
				
				 
 					Open_draft_theme(pagee , ade , idse , pide, 1);
                    
					
					
}
			});
			
}else{
	 
}







	 function page_Size(va){
 	  var newValue = va;
  var target = document.querySelector('.value');
  target.innerHTML = newValue;
document.getElementById("photo").style.height = newValue+"px";

}














	 function Bot_opt(w){
		 if(w == 0){
			 document.getElementById('bot_opt').style.display = "none";
			 document.getElementById('bot_opt2').style.display = "none";
		 }else{
			 document.getElementById('bot_opt').style.display = "block";
			 document.getElementById('bot_opt2').style.display = "block";
		 }
		 
	 }
	 
	 	function Save_profile(fb,yt,tw){

			
			}
		function Save_logo(){

}
				
	function Fill(){}
 

	 function Logo_pro(input) {}
		
		
		
	
	
	  function readURL(input) {}
		
		
		function logo_refresh(s){}
		
		
		
		
		
			 function readURL6(input) { }
		
		
		
		
		
		
		
		
		
		
		
		 function readURL1(input) { }
		
		
		 function readURL2(input) { }
		
		
		 function readURL3(input) { }
		
		
		
		 function readURL4(input) { }
		
	     function readURL5(input) { }
		
		
		
	






function Delete_page() {
 
  if (confirm("Are you sure you want to delete page ?")) {
    Delete_page_final();
  } else {
    
  }
}




function Delete_page_final(){
	
	
showPanel(0,'#f44336');
	var pageid =  document.getElementById('page_id').value;
	
	
	document.getElementById('load').style.display = "block";
	document.getElementById('Theme_here').style.display = "none";
	
	 $.ajax({
				url:"page_delete.php",
				type:"get",
				data:{pid:pageid},
				success:function(data){
				 $('#p_del_mess').html(data);
			
					Fetch_pages();
					document.getElementById('photo').innerHTML = '<div class="sd" style="opacity:0.5; margin-top:100px; padding:10px; height:100px; font-size:25px;  background-color:red; color:#fff; ">PAGE DELETED.</div>';
				document.getElementById('load').style.display = "none";
	document.getElementById('Theme_here').style.display = "block";
						document.getElementById('adapter').innerHTML = '';
		
				}
			})
	
}




function Add_page(co){

	if(co > 16){
		alert('Max Epaper Limit is 16');
	return;
	} 
		
	
	Draft('update');
	
	
	  $.ajax({
				url:"Themes/t104.php",
				type:"get",
				data:{head_img:'header_dummy.png' ,
				mb:'9576244038' ,
				email:'chhotu5470india@gmail.com',
				web:'',
				rni:'',
				n_name:''
				
				
				},
				success:function(data){
							close_all();
				 $('#Theme_here').html(data);	
				  $('#adapter').html(' <table style="width:100%; margin-top:2px;" id="tab_logic4"></table>');
				 
				 
				
				 
				 
				 document.getElementById('Theme_here').style.display = 'block';
					 	document.getElementById('txt_area').style.display = 'block';


    document.getElementById('page_id').value = Math.floor(100000000 + Math.random() * 900000000);
 Draft('save');

 
 
	
}
			})
	
	
	
}




		function Open_page(aa,bb, cc, dd,ee){
			
			//showPanel(0,'#f44336');
			Draft('update');
			Open_draft_theme(aa,bb,cc,dd,ee);
		
		}
		
		
		function hide_openedepaper(){
			 
			 
			 	var eo = document.getElementsByClassName('epaper_opened'); 
	                                    for(var i = 0; i < eo.length; i++){
									 	
	                                 	eo[i].style.display  = 'none';
										}
			 
			 
		}
		
		function show_homepage(){
			 	var eo = document.getElementsByClassName('home_class'); 
	                                    for(var i = 0; i < eo.length; i++){
										
	                                 	eo[i].style.display  = 'block';
										}
			 }
			 
			 
			 
			 	function show_epaperexport(){
			 
			 
			 	var eo = document.getElementsByClassName('epaper_export'); 
	                                    for(var i = 0; i < eo.length; i++){
										
	                                 	eo[i].style.display  = 'block';
										}
			  }
			  
			  
			  	function hide_epaperexport(){
			 
			 
			 	var eo = document.getElementsByClassName('epaper_export'); 
	                                    for(var i = 0; i < eo.length; i++){
										
	                                 	eo[i].style.display  = 'none';
										}
			  }
			  
			  
			  
			function show_openedepaper(){
			 
			 
			 	var eo = document.getElementsByClassName('epaper_opened'); 
	                                    for(var i = 0; i < eo.length; i++){
										
	                                 	eo[i].style.display  = 'block';
										}
			  }
		
		function hide_homepage(){
			 	var eo = document.getElementsByClassName('home_class'); 
	                                    for(var i = 0; i < eo.length; i++){
										
	                                 	eo[i].style.display  = 'none';
										}
			 }
		
		
	 
		
		
function Draft_open(id) {
	//hide_openedepaper();
	//show_homepage();
	  $.ajax({
				url:"pc_allepaper.php",
				type:"get",
				data:{user_id:'ovtc1Ms3UuznwFznYiwvM2PoMhKUHX33k8sLkNfHFNQOxeskBo'},
				success:function(data){
				 $('#related').html(data);
  
				}
			})
 
}



	 
 
 

function topFunction() {
  document.body.scrollTop = 0;
  document.documentElement.scrollTop = 0;
}



<!-------------------------->







function Theme_here_new_s( ids , c , page){
		

			}


function Theme_here_new(img , ids , c , page){

			}


function Fetch_imgs(id){
	
}

function Change_img(img, c){

}


function Theme_here(page){
	
 
		
			document.getElementById('close_btn').style.display = "block";

	showPanel(0,'#f44336');
			 // let person = prompt("your ePaper Name", "");
 // if (person != null) {
 	  document.getElementById('edit_epaper').innerHTML = "sanket ";
   New_epaper(page,'');
//  }
			}
			
			
			
			function New_epaper(page,e_name){
				
			
		
				document.getElementById('draft_view').style.display = "block";
		document.getElementById('txt_area').style.display = 'none';
	document.getElementById('Theme_here').style.display = 'none';
		document.getElementById('load').style.display = 'block';
document.getElementById('editable_area').style.display = 'block';
				document.getElementById('page_1').style.display = 'block';
				document.getElementById('page_2').style.display = 'none';
							
	 closeNav();
topFunction();

		var tt = Math.floor(100000000 + Math.random() * 900000000);			 
  $.ajax({
				url:"Themes/"+page,
				type:"get",
				data:{head_img:'header_dummy.png' ,
				mb:'9576244038' ,
				email:'chhotu5470india@gmail.com',
				web:'',
				rni:'',
				n_name:''
				
				
				},
				success:function(data){
							close_all();
				 $('#Theme_here').html(data);	
				  $('#adapter').html(' <table style="width:100%; margin-top:2px;" id="tab_logic4"></table>');
				 
				  
				 
				 document.getElementById('Theme_here').style.display = 'block';
		document.getElementById('load').style.display = 'none';
					 	document.getElementById('txt_area').style.display = 'block';


  document.getElementById('theme_id').value = tt;
    document.getElementById('page_id').value = Math.floor(100000000 + Math.random() * 900000000);
 Draft_save('save', e_name);
			   
}
			})
			
			}








 
function Open_draft_theme(page , ad , ids , pid, eie){
 
//enterFullscreen();
            // hide_homepage();
			 show_openedepaper();
			
			


		
  
  
 	
	
	  document.getElementById('theme_id').value = ids;
	   document.getElementById('page_id').value = pid;

	
	document.getElementById('draft_view').style.display = "block";
		document.getElementById('txt_area').style.display = 'none';
	document.getElementById('Theme_here').style.display = 'none';
		document.getElementById('load').style.display = 'block';
		
		
		
		
	document.getElementById('editable_area').style.display = 'block';


			//	document.getElementById('page_1').style.display = 'block';
			//	document.getElementById('page_2').style.display = 'none';
							
			 				
	 // closeNav();
//topFunction();


  $.ajax({
				url:ad,
				type:"get",
				data:{user_id:""},
				success:function(data){
			$('#adapter').html(data);
			
				var po = document.getElementsByClassName('too_row'); // get all elements
	 for(var i = 0; i < po.length; i++){
	    po[i].style.backgroundColor = "#e046ce";
		 po[i].style.color = "#fff";
		 }
		 
		 
	       var po = document.getElementsByClassName('too'); // get all elements
	 for(var i = 0; i < po.length; i++){
	    po[i].style.display = "none";
		 }
	 
	 
				}
			})
			
			
			
			

					
  $.ajax({
				url:page,
				type:"get",
				data:{head_img:'header_dummy.png' ,
				mb:'9576244038' ,
				email:'chhotu5470india@gmail.com',
				web:'',
				rni:'',
				n_name:''
				
				
				},
				success:function(data){
					
		
		 
							close_all();
				 $('#Theme_here').html(data);	
				   
				 	document.getElementById('Theme_here').style.display = 'block';
		//document.getElementById('load').style.display = 'none';
					 	document.getElementById('txt_area').style.display = 'block';
 //   Fill();
 
      

				}
			})
		
		   Fetch_pages();
		 Font_set();
		}





function Text_change(s){

// alert(s.box.length);

for (i=0;i<s.box.length; i++) {
  		var o = gid(s.box[i]);
		  		var t = gid("a"+s.box[i]);
  		if (o) {
  			o.style.display = "block";
			t.innerHTML = s.name[i];
  		}
		
			
		
  	}
}
	
	
	 function close_all(){
  	for (i=0;i<109; i++) {
  		var o = gid("user_"+i);
  		if (o) {
  			o.style.display = "none";
  		}
  	}
  }

	
function gid(a_id) {
	return document.getElementById (a_id)	;
}



  
  
function openHelp(){
	  $.ajax({
				url:"help.php",
				type:"get",
				data:{ep_id:'',uid:'',v:''},
				success:function(data){
				
				
				$('#profile').html(data);
				openprofile();
	 
				}
			})
}
  
  

  
  
	
function openprofile() {
	document.getElementById("myProfile").style.width = "100%";
	document.getElementById("backbtn2").style.display = "block";

}


function Mysaved(){

}

function closeprofile() {
  document.getElementById("myProfile").style.width = "0";
}

  
function openNav() {

  document.getElementById("mySidenav").style.width = "100%";
    document.getElementById("backbtn").style.display = "block";
}

function closeNav() {
		
 
}

function closeNav2() {
  document.getElementById("myProfile").style.width = "0";
      document.getElementById("backbtn2").style.display = "none";
}



	
		
		
		
		
	
	
		 
		 function downl(){ }

  
  function cancel_Export(){
	  hide_epaperexport();
	  show_openedepaper();
  }
  	function Export(){
		 
		
		hide_openedepaper();
		show_epaperexport();
		
				document.getElementById('f_ready').style.display = "block";
		document.getElementById('f_down').style.display = "none";
		document.getElementById('f_load').style.display = "none";



		document.getElementById('exp_load').style.display = "block";
		var va = document.getElementById('validity').value;
		Draft('update');
		
				  var s =  gid('theme_id');
  $.ajax({
				url:"pc_preview.php",
				type:"get",
				data:{ep_id:s.value,uid:'ovtc1Ms3UuznwFznYiwvM2PoMhKUHX33k8sLkNfHFNQOxeskBo',v:va,app:''},
				success:function(data){
				
				
				$('#profile').html(data);
				//getPDF();
			//	openprofile();
	 
				}
			})
			
			
	};
  
  
  
  function Save_set(){ }


    </script>
	<script>
	
		function Check_y_n(){
		
		           $.ajax({
				url:"plan_active_y_n.php",
				type:"get",
				data:{user_id:"ovtc1Ms3UuznwFznYiwvM2PoMhKUHX33k8sLkNfHFNQOxeskBo" },
				success:function(data){
					
		
		var getData = $.parseJSON(data);

				if(getData.valid == 'yes'){
				
		  document.getElementById('watermark').style.display = 'none';
		  document.getElementById('validity').value = getData.valid;
		  
		
		  
		  
				}
				else{
		  document.getElementById('watermark').style.display = 'block';
		   document.getElementById('validity').value = getData.valid;
				}
				
	 
				}
			})
			}
			
			
			
			
			
			
			
			
$(function(){

  $("#Text_here")

    // make sure br is always the lastChild of contenteditable
    .live("keyup mouseup", function(){
      if (!this.lastChild || this.lastChild.nodeName.toLowerCase() != "br") {
        this.appendChild(document.createChild("br"));
      }
    })

    // use br instead of div div
    .live("keypress", function(e){
      if (e.which == 13) {
        if (window.getSelection) {
          var selection = window.getSelection(),
              range = selection.getRangeAt(0),
              br = document.createElement("br");
          range.deleteContents();
          range.insertNode(br);
          range.setStartAfter(br);
          range.setEndAfter(br);
          range.collapse(false);
          selection.removeAllRanges();
          selection.addRange(range);
          return false;
        }
      }
    });

});
		
function rgbToHex(rgb) {
	 
    // Split the RGB string into individual components
    var components = rgb.match(/^rgb\((\d+),\s*(\d+),\s*(\d+)\)$/);

    // Convert each component to hexadecimal and ensure they have two digits
    var hex = '#' + ('0' + parseInt(components[1], 10).toString(16)).slice(-2) +
                     ('0' + parseInt(components[2], 10).toString(16)).slice(-2) +
                     ('0' + parseInt(components[3], 10).toString(16)).slice(-2);

    return hex.toUpperCase(); // Convert to uppercase for consistency
}
			
		function Sds(id){
			close_sutter_popup();
			close_sutter_popup_bottom();
			 
			 
			 
			 
			var col = document.getElementById(id).style.color;
 			if(col !== "" &&  col.startsWith("rgb")){
				 
			var ne = rgbToHex(col);
			
			document.getElementById('font_colorPicker').value = ne;
			}else{
			 
				document.getElementById('font_colorPicker').value = '#000';
			}
			
			
		
			
		 showPanel(1,'#f44336');
	showPanelf2(0,'#fcba03');
				
document.getElementById(id).addEventListener("input", function(e) {
   var q = document.getElementById(id).innerHTML;
   


	   

   						
   document.getElementById('Text_here').value = q;
}, false);

setTimeout(function() {
//var ds = document.getElementById(id);
		//	ds.contentEditable = "true";
    document.getElementById("Text_here").focus();
	document.getElementById("Text_here").select();
	
	 
		
		
}, 0);


 //if(document.documentElement.clientWidth < '800'){
//}

  var x = document.getElementById(id).style.fontSize;
  
   if(x != ""){
	var p = parseFloat(x);
	document.getElementById('fontsize').innerHTML = p/.5;
		 }
	 else{
		
		  	document.getElementById('fontsize').innerHTML = '-';
		  }	
  
  
    var li = document.getElementById(id).style.lineHeight;
  
   if(li != ""){
	var oi = parseFloat(li);
	document.getElementById('lineheight').innerHTML = oi;
		 }
	 else{
		
		  	document.getElementById('lineheight').innerHTML = '0.0';
		  }	
  
  
  
  
  

	var ce = document.getElementById(id);
	document.getElementById('user_90').style.display = "block";
	document.getElementById('user_90_mess').style.display = 'none';
	document.getElementById('Text_here').value = ce.innerHTML;
		document.getElementById('c_id').value = id;



ce.addEventListener('blur', function (e) {
 if(ce.innerHTML.length == '0'){
document.getElementById(id).innerHTML = "text here";
 }
 else{

 }
})

}


function Sds2(id){
	
}

document.getElementById('Text_here').addEventListener("input", function() {
   var q = document.getElementById('Text_here').value;
  	var a = document.getElementById('c_id').value;
document.getElementById(a).innerHTML = q.replace(/\r?\n/g,'<br/>');



}, false);

	
	
	
	
	
	
	
	
	
	
	function Selecta(id){
		document.getElementById('fetch_id').value = '#'+id;
		 $('#selecta').click();
	}

	 function Select_img(input) {
	var id = document.getElementById('fetch_id').value;
       compressImage(input,id);

		
        }
	
	
	
	function compressImage(input, id) {
	 
  const file = input.files[0];
  const reader = new FileReader();
  reader.readAsDataURL(file);
  reader.onload = function(event) {
    const img = new Image();
    img.src = event.target.result;
    img.onload = function() {
      const canvas = document.createElement('canvas');
      const ctx = canvas.getContext('2d');
      const width = img.width;
      const height = img.height;
      const max_size = 1024; // maximum size of the compressed image in pixels
      let new_width;
      let new_height;
      if (width > height) {
        new_width = max_size;
        new_height = Math.round(height * max_size / width);
      } else {
        new_height = max_size;
        new_width = Math.round(width * max_size / height);
      }
      canvas.width = new_width;
      canvas.height = new_height;
      ctx.drawImage(img, 0, 0, new_width, new_height);
      const compressed_dataurl = canvas.toDataURL(file.type, 0.7);

 $(id)
                        .attr('src', compressed_dataurl)
						.css({
						
						
						})
                        ;



	  // 0.7 is the compression quality
      // Now you can use the compressed_dataurl to upload the image to the server or display it on the page.
    };
  };
}
		 
	 
	  	function Draft(ty){
			
			document.getElementById('s_load').style.display = "block";
             var tid = document.getElementById('theme_id').value;
			  var pid = document.getElementById('page_id').value;
             var tc = document.getElementById('Theme_here').innerHTML;
			 var adapter = document.getElementById('adapter').innerHTML;

               var form_data = new FormData();  // Create a FormData object
			    form_data.append('ty', ty );
				form_data.append('tid', tid );
				form_data.append('pid', pid );
                form_data.append('tc', tc );  
		        form_data.append('adapter', adapter ); 
                form_data.append('uid', "ovtc1Ms3UuznwFznYiwvM2PoMhKUHX33k8sLkNfHFNQOxeskBo");


  $.ajax({
                url         : 'save_draft.php',     // point to server-side PHP script 
                dataType    : 'text',           // what to expect back from the PHP script, if anything
                cache       : false,
                contentType : false,
                processData : false,
                data        : form_data,                         
                type        : 'post',
                success     : function(output){
				// $('#draft_status').html(output);
				
				if(ty == "save"){
			//	Draft_open();
				}
				
				Fetch_pages();
				
					
		
 document.getElementById('s_load').style.display = "none";
                dr_img();				
                 //   alert(output);              // display response from the PHP script, if any
                }
         });
	        	
				
			}
	
	
	
	function movePage(no){
		if(no == 0 || no == ''){
			 return;
		}
		 var cx = confirm('Move this page ?');
 	 if(cx)
	 {Draft(no);}
		
	}
	
	
	
	 	function Draft_save(ty,e_name){
			document.getElementById('s_load').style.display = "block";
             var tid = document.getElementById('theme_id').value;
			  var pid = document.getElementById('page_id').value;
             var tc = document.getElementById('Theme_here').innerHTML;
			 var adapter = document.getElementById('adapter').innerHTML;

               var form_data = new FormData();  // Create a FormData object
			    form_data.append('ty', ty );
				form_data.append('tid', tid );
				form_data.append('pid', pid );
                form_data.append('tc', tc ); 
                form_data.append('e_name', e_name );       				
		        form_data.append('adapter', adapter ); 
                form_data.append('uid', "ovtc1Ms3UuznwFznYiwvM2PoMhKUHX33k8sLkNfHFNQOxeskBo");


  $.ajax({
                url         : 'save_draft.php',     // point to server-side PHP script 
                dataType    : 'text',           // what to expect back from the PHP script, if anything
                cache       : false,
                contentType : false,
                processData : false,
                data        : form_data,                         
                type        : 'post',
                success     : function(output){
				// $('#draft_status').html(output);
			//	Draft_open();
				Fetch_pages();
				 
document.getElementById('s_load').style.display = "none";
                dr_img();				
                 //   alert(output);              // display response from the PHP script, if any
                }
         });
	        	
				
				
			
			
			
			}
	
	
	function Fetch_pages(){
		
		  var tid = document.getElementById('theme_id').value;
		   var pid = document.getElementById('page_id').value;
		   
		  $.ajax({
				url:'pc_pages.php',
				type:"get",
				data:{ep_id:tid,p_id:pid},
				success:function(data){
				 
		 $('#pages_here').html(data);	
		 
		   $('#btn_'+pid+'').addClass('active');

				 	
}
			})
			
			
			
			
			
			
			
			
			
	}
	
	function open_sutter_popup(){
		
		  document.getElementById("myShutter").style.height = "100%";
 		
	}
	
	
	
	
	 
	
	
	
	function open_sutter_popup_bottom(){
		
		  document.getElementById("myShutterBottom").style.height = "100%";
 		
	}
		function close_sutter_popup_bottom(){
		
		  document.getElementById("myShutterBottom").style.height = "0";
 		
	}
	
	
	
	
		function close_sutter_popup(){
		
		  document.getElementById("myShutter").style.height = "0";
 		
	}
	
	
	
		function openShutter(ty1,ty2){
			
			 if(ty2 == 1){
				  document.getElementById('shutter_data').style.display = "block";

				 document.getElementById('page_setting').style.display = "none";
				 
				 
			close_sutter_popup();
			close_sutter_popup_bottom();
			
			  var ki = document.getElementById("tab_logic4");
			   var rowCount = ki.rows.length;
var sno = parseInt(rowCount);
 
			 
		 
		if(ty1 == 1 && sno > 0){
			 showPanel(4,'#f44336');
			  
			 
		}else{
			
		openSut(ty1 , ty2);
		}
		 
		 
		 
			 }else{
				 				 document.getElementById('shutter_data').style.display = "none";

				 document.getElementById('page_setting').style.display = "block";
				 
				 openSut(ty1 , ty2);
			 }
		 
		 
		 
		 
		 }
	
	
	function openSut(ty1,ty2){
		 open_sutter_popup();
		  $.ajax({
				url:'pc_popup.php',
				type:"GET",
				data:{ty1:ty1,ty2:ty2},
				success:function(data){
					
		 $('#shutter_data').html(data);	
		 	 	
}
			})
			
	}
	
	
	
		function openBottomShutter(col , sanketa){
			
			 open_sutter_popup_bottom();
		 
		  $.ajax({
				url:'pc_popup_bottom.php',
				type:"GET",
				data:{ty1:col,ty2:sanketa.length , ty3:JSON.stringify(sanketa)},
				success:function(data){
					
		 $('#bottom_shutter_data').html(data);	
		 	 	
}
			})
		 }
		 
		 
		 
	
	
		function draft_delete(sno , page , ad, e_name){
			if(e_name == ''){
				var e_name = 'No Name ePaper';
			}
			  if (confirm("Are you sure you want to delete '"+e_name+"' ?")) {
   Draft_final_delete(sno , page , ad);
  } else {
    
  }
  
  
  
  	
			
			}
			
			
			function Draft_final_delete(sno , page , ad){
				
             var tc = document.getElementById('Theme_here').innerHTML;

               var form_data = new FormData(); 
        form_data.append('sno', sno );
form_data.append('filee', page );
form_data.append('ad', ad );		



  $.ajax({
                url         : 'draft_delete.php',     // point to server-side PHP script 
                dataType    : 'text',           // what to expect back from the PHP script, if anything
                cache       : false,
                contentType : false,
                processData : false,
                data        : form_data,                         
                type        : 'post',
                success     : function(output){
				// $('#draft_status').html(output);
				Draft_open();

			
                
                }
         });
	        
			}
			
			
	</script>
	<script>
	
	
			function dr_img() {
			      document.getElementById('dr_img').style.display='block';
  setTimeout(
    function() {
       document.getElementById('dr_img').style.display='none';
    }, 600);
}





		function myClick() {
			      document.getElementById('Theme_here').style.border='10px solid #fff';
  setTimeout(
    function() {
      document.getElementById('Theme_here').style.border='none';
    }, 200);
}

var tabButtons=document.querySelectorAll(".tabContainer .buttonContainer button");
var tabPanels=document.querySelectorAll(".tabContainer  .tabPanel");

function showPanel(panelIndex,colorCode) {
	 	 
	 
//	document.getElementById('user_90').style.display = 'none';
	document.getElementById('tabs_content').style.display = "block";
    tabButtons.forEach(function(node){
        node.style.backgroundColor="";
        node.style.color="";
    });
    tabButtons[panelIndex].style.backgroundColor=colorCode;
    tabButtons[panelIndex].style.color="white";
    tabPanels.forEach(function(node){
        node.style.display="none";
    });
    tabPanels[panelIndex].style.display="block";
  //  tabPanels[panelIndex].style.backgroundColor=colorCode;
  
    

}



var tabButtons1=document.querySelectorAll(".tabContainer1 .buttonContainer1 button");
var tabPanels1=document.querySelectorAll(".tabContainer1  .tabPanel1");

function showPanel1(panelIndex,colorCode) {

	
	
//	document.getElementById('user_90').style.display = 'none';
	document.getElementById('tabs_content1').style.display = "block";
    tabButtons1.forEach(function(node){
        node.style.backgroundColor="";
        node.style.color="";
    });
    tabButtons1[panelIndex].style.backgroundColor=colorCode;
    tabButtons1[panelIndex].style.color="white";
    tabPanels1.forEach(function(node){
        node.style.display="none";
    });
    tabPanels1[panelIndex].style.display="block";
  //  tabPanels[panelIndex].style.backgroundColor=colorCode;
}



var tabButtonsf=document.querySelectorAll(".tabContainerf .buttonContainerf button");
var tabPanelsf=document.querySelectorAll(".tabContainerf  .tabPanelf");

function showPanelf(panelIndex,colorCode) {
//	document.getElementById('user_90').style.display = 'none';
	document.getElementById('tabs_contentf').style.display = "block";
    tabButtonsf.forEach(function(node){
        node.style.backgroundColor="";
        node.style.color="";
    });
    tabButtonsf[panelIndex].style.backgroundColor=colorCode;
    tabButtonsf[panelIndex].style.color="#000";
    tabPanelsf.forEach(function(node){
        node.style.display="none";
    });
    tabPanelsf[panelIndex].style.display="block";
  //  tabPanels[panelIndex].style.backgroundColor=colorCode;
}






var tabButtonsf2=document.querySelectorAll(".tabContainerf2 .buttonContainerf2 button");
var tabPanelsf2=document.querySelectorAll(".tabContainerf2  .tabPanelf2");

function showPanelf2(panelIndex,colorCode) {
//	document.getElementById('user_90').style.display = 'none';
	document.getElementById('tabs_contentf2').style.display = "block";
    tabButtonsf2.forEach(function(node){
        node.style.backgroundColor="";
        node.style.color="";
    });
    tabButtonsf2[panelIndex].style.backgroundColor=colorCode;
    tabButtonsf2[panelIndex].style.color="#000";
    tabPanelsf2.forEach(function(node){
        node.style.display="none";
    });
    tabPanelsf2[panelIndex].style.display="block";
  //  tabPanels[panelIndex].style.backgroundColor=colorCode;
}







showPanel(0,'#f44336');
</script>





<script>
function b_News_set(a,b,c){
	 var sanketa = [];
	var vb = 'ad_'+b;
      var b_colorq = document.getElementsByClassName(vb);
     for(var i = 0; i < b_colorq.length; i++){
		
	 // sanketa.push(b_colorq[i].src);
	   sanketa.push(b_colorq[i].src+","+b_colorq[i].id);
 										
	 }
	// alert(sanketa[0]);
	
	
	unk_a = a;
	unk_b = b;
	unk_c = c;
	
openBottomShutter(c , sanketa);
 
//	 Dialog.open_Th(a,b,c,sanketa);
	// 	alert('dsdsdsd,3');
	
	
 }

</script>




 

<script>



 function toggleScreen(){
  if (document.fullscreenElement) {
    exitFullscreen();
  } else {
    enterFullscreen();
  }
 }


   document.addEventListener("keydown", onEscKeyPress);


function  onEscKeyPress(){
	
	
	  if (event.key == 'F11') {
        
        event.preventDefault();
		  if (document.fullscreenElement) {
    exitFullscreen();
  } else {
    enterFullscreen();
  }
       }
	   
}


	   
	   

function enterFullscreen() {
   const element = document.documentElement;
  if (element.requestFullscreen) {
    element.requestFullscreen();
  } else if (element.mozRequestFullScreen) {
    element.mozRequestFullScreen();
  } else if (element.webkitRequestFullscreen) {
    element.webkitRequestFullscreen();
  } else if (element.msRequestFullscreen) {
    element.msRequestFullscreen();
  }
}

function exitFullscreen() {
  if (document.exitFullscreen) {
    document.exitFullscreen();
  } else if (document.mozCancelFullScreen) {
    document.mozCancelFullScreen();
  } else if (document.webkitExitFullscreen) {
    document.webkitExitFullscreen();
  } else if (document.msExitFullscreen) {
    document.msExitFullscreen();
  }
}





 </script>


 
<div id="h1" style="display:none;">
<img id="gbbvcfb" onClick="Selecta(this.id)"  oncontextmenu="Img_edit(this.id);" class="edit_image"  src="img/header_dummy.png" style="max-height:90px; width:100%;">
<div id="mydrag" style="display:none;">
  <div id="mydivheader"><div style="color:red; font-weight:bold; font-size:10px; font-family: 'Yatra One', cursive;  " id="txt_666" onClick="Sds(this.id);" onBlur="Sds2(this.id);" spellcheck="false">अखंड भारत की बुलंद  आवाज़</div> </div>
</div>
</div>



<style>
    canvas {
        border: 1px solid black;
        margin-top: 10px;
    }
	
	  .context-menu {
        display: none;
        position: absolute;
        background-color: #fff;
        border: 1px solid #ccc;
        box-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        padding: 5px 0;
        z-index: 1000;
    }
    .context-menu-item {
        padding: 5px 20px;
        cursor: pointer;
    }
    .context-menu-item:hover {
        background-color: #f0f0f0;
    }
	
</style>
<div class="context-menu" id="contextMenu">
    <div class="context-menu-item" id="option1">
	
	<div>
<input type="file" id="fileInput" accept="image/*">
<div>
    New Width: <input type="number" id="newWidth" value="100">
    New Height: <input type="number" id="newHeight" value="100">
    <button id="cropButton">Crop</button>
</div>
<canvas id="canvas"></canvas>

</div>
	
	
	</div>
    <div class="context-menu-item" id="option2">Option 2</div>
</div>





<script>
    var target = document.getElementById('Theme_here');
    const contextMenu = document.getElementById('contextMenu');
    const option1 = document.getElementById('option1');
    const option2 = document.getElementById('option2');
  let currentImage = null;
function Img_edit(id){
	currentImage = id;
 	 contextMenu.style.display = 'block';
            contextMenu.style.left = event.clientX + 'px';
            contextMenu.style.top = event.clientY + 'px';
}

  const images = document.querySelectorAll('.edit_image');
    images.forEach(image => {
        image.addEventListener('contextmenu', function(event) {
            event.preventDefault();
      
            // Show the context menu at the mouse position
            contextMenu.style.display = 'block';
            contextMenu.style.left = event.clientX + 'px';
            contextMenu.style.top = event.clientY + 'px';
			
			
        });
    });
	
	/*
	
    target.addEventListener('contextmenu', function(event) {
        event.preventDefault();
        
        // Show the context menu at the mouse position
        contextMenu.style.display = 'block';
        contextMenu.style.left = event.clientX + 'px';
        contextMenu.style.top = event.clientY + 'px';
    });
	*/

    option1.addEventListener('click', function() {
        
      //  hideContextMenu();
    });

    option2.addEventListener('click', function() {
        alert('Option 2 clicked');
        hideContextMenu();
    });

    // Hide the context menu when clicking outside of it
    document.addEventListener('click', function(event) {
               if (!contextMenu.contains(event.target)) {

            hideContextMenu();
			   }
    });

    function hideContextMenu() {
		
        contextMenu.style.display = 'none';
    }
	
	
	
	
	

</script>
<script>
    const fileInput = document.getElementById('fileInput');
    const canvas = document.getElementById('canvas');
    const ctx = canvas.getContext('2d');
    const newWidthInput = document.getElementById('newWidth');
    const newHeightInput = document.getElementById('newHeight');
    const cropButton = document.getElementById('cropButton');

    fileInput.addEventListener('change', function(event) {
        const file = event.target.files[0];
        const reader = new FileReader();

        reader.onload = function(readerEvent) {
            const image = new Image();
            image.onload = function() {
                // Set canvas dimensions to the image dimensions
                canvas.width = image.width;
                canvas.height = image.height;

                // Draw the image on the canvas
                ctx.drawImage(image, 0, 0);
            };
            image.src = readerEvent.target.result;
        };
        reader.readAsDataURL(file);
    });

    cropButton.addEventListener('click', function() {
        const newWidth = parseInt(newWidthInput.value);
        const newHeight = parseInt(newHeightInput.value);

        // Check if the inputs are valid
        if (isNaN(newWidth) || isNaN(newHeight) || newWidth <= 0 || newHeight <= 0) {
            alert('Please enter valid width and height values.');
            return;
        }

        const croppedImageData = getCroppedImageData(canvas, newWidth, newHeight);

        // Clear the canvas
        ctx.clearRect(0, 0, canvas.width, canvas.height);

        // Set canvas dimensions to the new size
        canvas.width = newWidth;
        canvas.height = newHeight;

        // Draw the cropped image data onto the canvas
        ctx.putImageData(croppedImageData, 0, 0);
		const dataURL = canvas.toDataURL();

		document.getElementById(currentImage).src = dataURL;
		hideContextMenu();
		
		
    });

    function getCroppedImageData(canvas, newWidth, newHeight) {
        const originalImageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
        const croppedImageData = ctx.createImageData(newWidth, newHeight);

        // Perform resizing using nearest neighbor interpolation
        for (let y = 0; y < newHeight; y++) {
            for (let x = 0; x < newWidth; x++) {
                const originalX = Math.floor(x * canvas.width / newWidth);
                const originalY = Math.floor(y * canvas.height / newHeight);

                const originalIndex = (originalY * canvas.width + originalX) * 4;
                const newIndex = (y * newWidth + x) * 4;

                for (let i = 0; i < 4; i++) {
                    croppedImageData.data[newIndex + i] = originalImageData.data[originalIndex + i];
                }
            }
        }

        return croppedImageData;
    }
	
	
	hide_epaperexport();
	
	
 


	
	
var options = [
    {"fontLang": "1", "fontFamily": "'Akshar', sans-serif","fontName": "Akshar" },
	{"fontLang": "1","fontFamily": "'Sahitya', sans-serif","fontName": "Sahitya" },
	{"fontLang": "1","fontFamily": "'Teko', sans-serif","fontName": "Teko" },
	{"fontLang": "1","fontFamily": "'Baloo 2', cursive","fontName": "Baloo 2" },
	{"fontLang": "1","fontFamily": "'Palanquin', sans-serif","fontName": "Palanquin" },
	{"fontLang": "1","fontFamily": "'Biryani', sans-serif","fontName": "Biryani" },
	{"fontLang": "1","fontFamily": "'Tiro Devanagari Hindi', serif","fontName": "Tiro Devanagari Hindi" },
	{"fontLang": "1","fontFamily": "'Martel', serif","fontName": "Martel" },
	{"fontLang": "1","fontFamily": "'Eczar', serif","fontName": "Eczar" },
	{"fontLang": "1","fontFamily": "'Noto Sans Devanagari', sans-serif","fontName": "Noto Sans Devanagari" },
	{"fontLang": "1","fontFamily": "'Rajdhani', sans-serif","fontName": "Rajdhani" },
	{"fontLang": "1","fontFamily": "'Sahitya', serif","fontName": "Sahitya serif" },
	{"fontLang": "1","fontFamily": "'Tiro Devanagari Marathi', serif","fontName": "Tiro Devanagari Marathi" },
	{"fontLang": "1","fontFamily": "'Sura', serif","fontName": "Sura" },
	{"fontLang": "1","fontFamily": "'Tiro Devanagari Sanskrit', serif","fontName": "Tiro Devanagari Sanskrit" },
	{"fontLang": "1","fontFamily": "'Mukta Vaani', sans-serif","fontName": "Mukta Vaani" },
	{"fontLang": "1","fontFamily": "'Noto Serif Gujarati', serif","fontName": "Noto Serif Gujarati" },
	{"fontLang": "1","fontFamily": "'Hind Vadodara', sans-serif', serif","fontName": "Hind Vadodara" }

	];


 
setFontLang(1);
function setFontLang(lg){
   var selectElement = document.getElementById("fontSelector");
           
             selectElement.innerHTML = "";
            options.forEach(function(optionText) {
				if(optionText.fontLang == lg){
                var option = document.createElement("option");
                option.text = optionText.fontName;
                option.value = optionText.fontFamily; // Set value to lowercase without spaces
                option.style.fontFamily = optionText.fontFamily;
				selectElement.add(option);
				}
            });
}



setMainFont();
function setMainFont(){
   var selectElement = document.getElementById("fontSelector_title");
   var fontSelector_desc = document.getElementById("fontSelector_desc");
             selectElement.innerHTML = "";
			  fontSelector_desc.innerHTML = "";
            options.forEach(function(optionText) {
 					
                var option = document.createElement("option");
                option.text = optionText.fontName;
                option.value = optionText.fontFamily;
                option.style.fontFamily = optionText.fontFamily;

                selectElement.add(option);
				 
				 var option = document.createElement("option");
                option.text = optionText.fontName;
                option.value = optionText.fontFamily;
				 option.style.fontFamily = optionText.fontFamily;
                fontSelector_desc.add(option);
				
				
			 
            });
}





</script>



