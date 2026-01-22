





<div id="add_rowr" class="full_row">




<div>
<table>
<tr>
<td><div class="row_txt" >Row: 8</div></td>

<td> <div class="too_row sd td_col" id="too_row_<?=$_GET['id']?>_1" onclick="Layout_edit('sub_layout_<?=$_GET['id']?>'); Open_col('row1_<?=$_GET['id']?>' , this.id); Hover('hcol_<?=$_GET['id']?>_1');   b_News_set('col_3_<?=$_GET['id']?>_1'  , 'selected_set_<?=$_GET['id']?>_1' , 'b_3'); " style="width:45px;">3</div> </td>
<td> <div class="too_row sd td_col" id="too_row_<?=$_GET['id']?>_2" onclick="Layout_edit('sub_layout_<?=$_GET['id']?>'); Open_col('row2_<?=$_GET['id']?>'  , this.id);  Hover('hcol_<?=$_GET['id']?>_2');  b_News_set('col_3_<?=$_GET['id']?>_2'  , 'selected_set_<?=$_GET['id']?>_2' , 'b_3'); " style="width:45px;  ">3</div> </td>
<td> <div class="too_row sd td_col" id="too_row_<?=$_GET['id']?>_3" onclick="Layout_edit('sub_layout_<?=$_GET['id']?>'); Open_col('row3_<?=$_GET['id']?>'  , this.id);  Hover('hcol_<?=$_GET['id']?>_3');  b_News_set('col_3_<?=$_GET['id']?>_3'  , 'selected_set_<?=$_GET['id']?>_3' , 'b_3'); " style="width:45px;  ">3</div> </td>
<td> <div class="too_row sd td_col" id="too_row_<?=$_GET['id']?>_4" onclick="Layout_edit('sub_layout_<?=$_GET['id']?>'); Open_col('row4_<?=$_GET['id']?>' , this.id);  Hover('hcol_<?=$_GET['id']?>_4');  b_News_set('col_3_<?=$_GET['id']?>_4'  , 'selected_set_<?=$_GET['id']?>_4' , 'b_3'); " style="width:45px;">3</div> </td>



<td> <div style=" text-align:center; background-color:#fff; margin-left:40px;"> <i  onclick="M_Row_del('<?=$_GET['id']?>');" style="color:red; padding:3px; font-size:30px; cursor:pointer;" class="fa fa-trash"></i> </div> </td>
<td > <div style=" text-align:center; margin-left:30px; ">                      <i  style="padding:3px; font-size:30px; color:#fff; font-weight:bold; cursor:pointer; " onclick="Rowup('sub_layout_<?=$_GET['id']?>');" class="fa fa-angle-up"></i> </div> </td>
</tr>
</table>
</div>


<div class="sub_l" style="display:none;    " id="sub_layout_<?=$_GET['id']?>">
<table style=" width:100%;  ">








<tr style="display:none;" class="too" id="row1_<?=$_GET['id']?>">
<td style="width:100%;">
<div style="width:100%; ">
<table style="width:100%;" >
<tr style="border-bottom:0.5px solid #fff; ">

<td style="  width:100%; padding:2px;   ">
<div  style="width:100%; overflow:auto;" >
<table style=" " id="">
<tr id="selected_set_<?=$_GET['id']?>_1">
</tr>
</table>
</div>
</td>
</tr>
<tr>


<td style="width:100%;">
<div id="scroll_<?=$_GET['id']?>_1" style=" padding:5px; width:100%;  overflow:auto;   " >
<table></table>
<table style="   " id="">

<tr>

<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'col_12_1.html' , 'selected_set_<?=$_GET['id']?>_1' , 'advt.png' );">
<img src="<?= base_url('uploads/icon/advt.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>

 
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'rashifal_1.html' , 'selected_set_<?=$_GET['id']?>_1' , 'rashifal_1.png' );">
<img src="<?= base_url('uploads/icon/rashifal_1.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'missing1.html' , 'selected_set_<?=$_GET['id']?>_1' , 'missing1.jpg' );">
<img src="<?= base_url('uploads/icon/missing1.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'ad14.html' , 'selected_set_<?=$_GET['id']?>_1' , 'ad14.jpg' );">
<img src="<?= base_url('uploads/icon/ad14.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'ad13.html' , 'selected_set_<?=$_GET['id']?>_1' , 'ad13.jpg' );">
<img src="<?= base_url('uploads/icon/ad13.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'ad10.html' , 'selected_set_<?=$_GET['id']?>_1' , 'ad10.jpg' );">
<img src="<?= base_url('uploads/icon/ad10.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'ad9.html' , 'selected_set_<?=$_GET['id']?>_1' , 'ad9.jpg' );">
<img src="<?= base_url('uploads/icon/ad9.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'ad4.html' , 'selected_set_<?=$_GET['id']?>_1' , 'ad4.jpg' );">
<img src="<?= base_url('uploads/icon/ad4.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'ad3.html' , 'selected_set_<?=$_GET['id']?>_1' , 'ad3.jpg' );">
<img src="<?= base_url('uploads/icon/ad3.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'ad2.html' , 'selected_set_<?=$_GET['id']?>_1' , 'ad2.jpg' );">
<img src="<?= base_url('uploads/icon/ad2.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'ad1.html' , 'selected_set_<?=$_GET['id']?>_1' , 'ad1.jpg' );">
<img src="<?= base_url('uploads/icon/ad1.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'col_3_8.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_3_8.png' );">
<img src="<?= base_url('uploads/icon/col_3_8.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'col_3_7.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_3_7.png' );">
<img src="<?= base_url('uploads/icon/col_3_7.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'col_3_6.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_3_6.png' );">
<img src="<?= base_url('uploads/icon/col_3_6.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'col_3_5.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_3_5.png' );">
<img src="<?= base_url('uploads/icon/col_3_5.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'col_2_12.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_2_12.png' );">
<img src="<?= base_url('uploads/icon/col_2_12.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'col_2_11.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_2_11.png' );">
<img src="<?= base_url('uploads/icon/col_2_11.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'col_94.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_94.png' );">
<img src="<?= base_url('uploads/icon/col_94.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'col_93.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_93.png' );">
<img src="<?= base_url('uploads/icon/col_93.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'col_92.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_92.png' );">
<img src="<?= base_url('uploads/icon/col_92.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'col_4_9.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_4_9.png' );">
<img src="<?= base_url('uploads/icon/col_4_9.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'col_4_8.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_4_8.png' );">
<img src="<?= base_url('uploads/icon/col_4_8.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'col_4_6.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_4_6.png' );">
<img src="<?= base_url('uploads/icon/col_4_6.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'col_12.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_12.png' );">
<img src="<?= base_url('uploads/icon/col_12.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'col2_11.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col2_11.png' );">
<img src="<?= base_url('uploads/icon/col2_11.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'col2_10.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col2_10.png' );">
<img src="<?= base_url('uploads/icon/col2_10.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'startq.html?s=6' , 'selected_set_<?=$_GET['id']?>_1' , 'start_6.png' );">
<img src="<?= base_url('uploads/icon/start_6.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'startq.html?s=5' , 'selected_set_<?=$_GET['id']?>_1' , 'start_5.png' );">
<img src="<?= base_url('uploads/icon/start_5.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'startq.html?s=4' , 'selected_set_<?=$_GET['id']?>_1' , 'start_4.png' );">
<img src="<?= base_url('uploads/icon/start_4.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'startq.html?s=3' , 'selected_set_<?=$_GET['id']?>_1' , 'start_3.png' );">
<img src="<?= base_url('uploads/icon/start_3.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'startq.html?s=2' , 'selected_set_<?=$_GET['id']?>_1' , 'start_2.png' );">
<img src="<?= base_url('uploads/icon/start_2.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'startq.html?s=1' , 'selected_set_<?=$_GET['id']?>_1' , 'start_1.png' );">
<img src="<?= base_url('uploads/icon/start_1.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'col_3_4.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_3_4.png' );">
<img src="<?= base_url('uploads/icon/col_3_4.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'col_3_3.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_3_3.png' );">
<img src="<?= base_url('uploads/icon/col_3_3.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'col_3_2.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_3_2.png' );">
<img src="<?= base_url('uploads/icon/col_3_2.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'col_3_1.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_3_1.png' );">
<img src="<?= base_url('uploads/icon/col_3_1.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'col_6_9.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_6_9.png' );">
<img src="<?= base_url('uploads/icon/col_6_9.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'col_6_8.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_6_8.png' );">
<img src="<?= base_url('uploads/icon/col_6_8.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'col_2_10.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_2_10.png' );">
<img src="<?= base_url('uploads/icon/col_2_10.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'col_2_9.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_2_9.png' );">
<img src="<?= base_url('uploads/icon/col_2_9.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_1' , 'col_2_8.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_2_8.png' );">
<img src="<?= base_url('uploads/icon/col_2_8.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			

</tr>
</table>
</div>
</td>
</tr>

</table>
</div>
</td>
</tr>



<!--------------------------------------------------------------------------------------------------------------------->



<tr style="display:none;" class="too" id="row2_<?=$_GET['id']?>">
<td style="width:100%;">
<div style="width:100%; ">
<table style="width:100%;" >
<tr style="border-bottom:0.5px solid #fff; ">

<td style=" width:100%; padding:2px;   ">
<div  style="width:100%; overflow:auto;" >
<table style=" " id="">
<tr id="selected_set_<?=$_GET['id']?>_2">
</tr>
</table>
</div>
</td>
</tr>
<tr>


<td style="width:100%;">
<div id="scroll_<?=$_GET['id']?>_2" style=" padding:5px; width:100%;  overflow:auto;  " >
<table style="  " id="">
<tr>
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'col_12_1.html' , 'selected_set_<?=$_GET['id']?>_2' , 'advt.png' );">
<img src="<?= base_url('uploads/icon/advt.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
 
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'rashifal_1.html' , 'selected_set_<?=$_GET['id']?>_2' , 'rashifal_1.png' );">
<img src="<?= base_url('uploads/icon/rashifal_1.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'missing1.html' , 'selected_set_<?=$_GET['id']?>_2' , 'missing1.jpg' );">
<img src="<?= base_url('uploads/icon/missing1.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'ad14.html' , 'selected_set_<?=$_GET['id']?>_2' , 'ad14.jpg' );">
<img src="<?= base_url('uploads/icon/ad14.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'ad13.html' , 'selected_set_<?=$_GET['id']?>_2' , 'ad13.jpg' );">
<img src="<?= base_url('uploads/icon/ad13.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'ad10.html' , 'selected_set_<?=$_GET['id']?>_2' , 'ad10.jpg' );">
<img src="<?= base_url('uploads/icon/ad10.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'ad9.html' , 'selected_set_<?=$_GET['id']?>_2' , 'ad9.jpg' );">
<img src="<?= base_url('uploads/icon/ad9.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'ad4.html' , 'selected_set_<?=$_GET['id']?>_2' , 'ad4.jpg' );">
<img src="<?= base_url('uploads/icon/ad4.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'ad3.html' , 'selected_set_<?=$_GET['id']?>_2' , 'ad3.jpg' );">
<img src="<?= base_url('uploads/icon/ad3.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'ad2.html' , 'selected_set_<?=$_GET['id']?>_2' , 'ad2.jpg' );">
<img src="<?= base_url('uploads/icon/ad2.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'ad1.html' , 'selected_set_<?=$_GET['id']?>_2' , 'ad1.jpg' );">
<img src="<?= base_url('uploads/icon/ad1.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'col_3_8.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_3_8.png' );">
<img src="<?= base_url('uploads/icon/col_3_8.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'col_3_7.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_3_7.png' );">
<img src="<?= base_url('uploads/icon/col_3_7.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'col_3_6.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_3_6.png' );">
<img src="<?= base_url('uploads/icon/col_3_6.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'col_3_5.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_3_5.png' );">
<img src="<?= base_url('uploads/icon/col_3_5.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'col_2_12.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_2_12.png' );">
<img src="<?= base_url('uploads/icon/col_2_12.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'col_2_11.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_2_11.png' );">
<img src="<?= base_url('uploads/icon/col_2_11.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'col_94.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_94.png' );">
<img src="<?= base_url('uploads/icon/col_94.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'col_93.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_93.png' );">
<img src="<?= base_url('uploads/icon/col_93.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'col_92.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_92.png' );">
<img src="<?= base_url('uploads/icon/col_92.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'col_4_9.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_4_9.png' );">
<img src="<?= base_url('uploads/icon/col_4_9.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'col_4_8.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_4_8.png' );">
<img src="<?= base_url('uploads/icon/col_4_8.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'col_4_6.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_4_6.png' );">
<img src="<?= base_url('uploads/icon/col_4_6.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'col_12.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_12.png' );">
<img src="<?= base_url('uploads/icon/col_12.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'col2_11.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col2_11.png' );">
<img src="<?= base_url('uploads/icon/col2_11.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'col2_10.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col2_10.png' );">
<img src="<?= base_url('uploads/icon/col2_10.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'startq.html?s=6' , 'selected_set_<?=$_GET['id']?>_2' , 'start_6.png' );">
<img src="<?= base_url('uploads/icon/start_6.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'startq.html?s=5' , 'selected_set_<?=$_GET['id']?>_2' , 'start_5.png' );">
<img src="<?= base_url('uploads/icon/start_5.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'startq.html?s=4' , 'selected_set_<?=$_GET['id']?>_2' , 'start_4.png' );">
<img src="<?= base_url('uploads/icon/start_4.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'startq.html?s=3' , 'selected_set_<?=$_GET['id']?>_2' , 'start_3.png' );">
<img src="<?= base_url('uploads/icon/start_3.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'startq.html?s=2' , 'selected_set_<?=$_GET['id']?>_2' , 'start_2.png' );">
<img src="<?= base_url('uploads/icon/start_2.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'startq.html?s=1' , 'selected_set_<?=$_GET['id']?>_2' , 'start_1.png' );">
<img src="<?= base_url('uploads/icon/start_1.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'col_3_4.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_3_4.png' );">
<img src="<?= base_url('uploads/icon/col_3_4.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'col_3_3.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_3_3.png' );">
<img src="<?= base_url('uploads/icon/col_3_3.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'col_3_2.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_3_2.png' );">
<img src="<?= base_url('uploads/icon/col_3_2.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'col_3_1.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_3_1.png' );">
<img src="<?= base_url('uploads/icon/col_3_1.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'col_6_9.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_6_9.png' );">
<img src="<?= base_url('uploads/icon/col_6_9.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'col_6_8.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_6_8.png' );">
<img src="<?= base_url('uploads/icon/col_6_8.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'col_2_10.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_2_10.png' );">
<img src="<?= base_url('uploads/icon/col_2_10.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'col_2_9.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_2_9.png' );">
<img src="<?= base_url('uploads/icon/col_2_9.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_2' , 'col_2_8.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_2_8.png' );">
<img src="<?= base_url('uploads/icon/col_2_8.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			</tr>
</table>
</div>
</td>
</tr>

</table>
</div>
</td>
</tr>



<!----------------------------------------------------------------------------------------------------------------------------->




<tr style="display:none;" class="too" id="row3_<?=$_GET['id']?>">
<td style="width:100%;">
<div style="width:100%; ">
<table style="width:100%;" >
<tr style="border-bottom:0.5px solid #fff; ">

<td style=" width:100%; padding:2px;   ">
<div  style="width:100%; overflow:auto;" >
<table style=" " id="">
<tr id="selected_set_<?=$_GET['id']?>_3">
</tr>
</table>
</div>
</td>
</tr>
<tr>


<td style="width:100%;">
<div id="scroll_<?=$_GET['id']?>_3" style=" padding:5px; width:100%;  overflow:auto; " >
<table style="  " id="">
<tr>
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'col_12_1.html' , 'selected_set_<?=$_GET['id']?>_3' , 'advt.png' );">
<img src="<?= base_url('uploads/icon/advt.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
 
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'rashifal_1.html' , 'selected_set_<?=$_GET['id']?>_3' , 'rashifal_1.png' );">
<img src="<?= base_url('uploads/icon/rashifal_1.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'missing1.html' , 'selected_set_<?=$_GET['id']?>_3' , 'missing1.jpg' );">
<img src="<?= base_url('uploads/icon/missing1.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'ad14.html' , 'selected_set_<?=$_GET['id']?>_3' , 'ad14.jpg' );">
<img src="<?= base_url('uploads/icon/ad14.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'ad13.html' , 'selected_set_<?=$_GET['id']?>_3' , 'ad13.jpg' );">
<img src="<?= base_url('uploads/icon/ad13.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'ad10.html' , 'selected_set_<?=$_GET['id']?>_3' , 'ad10.jpg' );">
<img src="<?= base_url('uploads/icon/ad10.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'ad9.html' , 'selected_set_<?=$_GET['id']?>_3' , 'ad9.jpg' );">
<img src="<?= base_url('uploads/icon/ad9.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'ad4.html' , 'selected_set_<?=$_GET['id']?>_3' , 'ad4.jpg' );">
<img src="<?= base_url('uploads/icon/ad4.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'ad3.html' , 'selected_set_<?=$_GET['id']?>_3' , 'ad3.jpg' );">
<img src="<?= base_url('uploads/icon/ad3.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'ad2.html' , 'selected_set_<?=$_GET['id']?>_3' , 'ad2.jpg' );">
<img src="<?= base_url('uploads/icon/ad2.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'ad1.html' , 'selected_set_<?=$_GET['id']?>_3' , 'ad1.jpg' );">
<img src="<?= base_url('uploads/icon/ad1.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'col_3_8.html' , 'selected_set_<?=$_GET['id']?>_3' , 'col_3_8.png' );">
<img src="<?= base_url('uploads/icon/col_3_8.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'col_3_7.html' , 'selected_set_<?=$_GET['id']?>_3' , 'col_3_7.png' );">
<img src="<?= base_url('uploads/icon/col_3_7.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'col_3_6.html' , 'selected_set_<?=$_GET['id']?>_3' , 'col_3_6.png' );">
<img src="<?= base_url('uploads/icon/col_3_6.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'col_3_5.html' , 'selected_set_<?=$_GET['id']?>_3' , 'col_3_5.png' );">
<img src="<?= base_url('uploads/icon/col_3_5.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'col_2_12.html' , 'selected_set_<?=$_GET['id']?>_3' , 'col_2_12.png' );">
<img src="<?= base_url('uploads/icon/col_2_12.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'col_2_11.html' , 'selected_set_<?=$_GET['id']?>_3' , 'col_2_11.png' );">
<img src="<?= base_url('uploads/icon/col_2_11.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'col_94.html' , 'selected_set_<?=$_GET['id']?>_3' , 'col_94.png' );">
<img src="<?= base_url('uploads/icon/col_94.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'col_93.html' , 'selected_set_<?=$_GET['id']?>_3' , 'col_93.png' );">
<img src="<?= base_url('uploads/icon/col_93.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'col_92.html' , 'selected_set_<?=$_GET['id']?>_3' , 'col_92.png' );">
<img src="<?= base_url('uploads/icon/col_92.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'col_4_9.html' , 'selected_set_<?=$_GET['id']?>_3' , 'col_4_9.png' );">
<img src="<?= base_url('uploads/icon/col_4_9.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'col_4_8.html' , 'selected_set_<?=$_GET['id']?>_3' , 'col_4_8.png' );">
<img src="<?= base_url('uploads/icon/col_4_8.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'col_4_6.html' , 'selected_set_<?=$_GET['id']?>_3' , 'col_4_6.png' );">
<img src="<?= base_url('uploads/icon/col_4_6.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'col_12.html' , 'selected_set_<?=$_GET['id']?>_3' , 'col_12.png' );">
<img src="<?= base_url('uploads/icon/col_12.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'col2_11.html' , 'selected_set_<?=$_GET['id']?>_3' , 'col2_11.png' );">
<img src="<?= base_url('uploads/icon/col2_11.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'col2_10.html' , 'selected_set_<?=$_GET['id']?>_3' , 'col2_10.png' );">
<img src="<?= base_url('uploads/icon/col2_10.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'startq.html?s=6' , 'selected_set_<?=$_GET['id']?>_3' , 'start_6.png' );">
<img src="<?= base_url('uploads/icon/start_6.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'startq.html?s=5' , 'selected_set_<?=$_GET['id']?>_3' , 'start_5.png' );">
<img src="<?= base_url('uploads/icon/start_5.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'startq.html?s=4' , 'selected_set_<?=$_GET['id']?>_3' , 'start_4.png' );">
<img src="<?= base_url('uploads/icon/start_4.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'startq.html?s=3' , 'selected_set_<?=$_GET['id']?>_3' , 'start_3.png' );">
<img src="<?= base_url('uploads/icon/start_3.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'startq.html?s=2' , 'selected_set_<?=$_GET['id']?>_3' , 'start_2.png' );">
<img src="<?= base_url('uploads/icon/start_2.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'startq.html?s=1' , 'selected_set_<?=$_GET['id']?>_3' , 'start_1.png' );">
<img src="<?= base_url('uploads/icon/start_1.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'col_3_4.html' , 'selected_set_<?=$_GET['id']?>_3' , 'col_3_4.png' );">
<img src="<?= base_url('uploads/icon/col_3_4.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'col_3_3.html' , 'selected_set_<?=$_GET['id']?>_3' , 'col_3_3.png' );">
<img src="<?= base_url('uploads/icon/col_3_3.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'col_3_2.html' , 'selected_set_<?=$_GET['id']?>_3' , 'col_3_2.png' );">
<img src="<?= base_url('uploads/icon/col_3_2.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'col_3_1.html' , 'selected_set_<?=$_GET['id']?>_3' , 'col_3_1.png' );">
<img src="<?= base_url('uploads/icon/col_3_1.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'col_6_9.html' , 'selected_set_<?=$_GET['id']?>_3' , 'col_6_9.png' );">
<img src="<?= base_url('uploads/icon/col_6_9.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'col_6_8.html' , 'selected_set_<?=$_GET['id']?>_3' , 'col_6_8.png' );">
<img src="<?= base_url('uploads/icon/col_6_8.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'col_2_10.html' , 'selected_set_<?=$_GET['id']?>_3' , 'col_2_10.png' );">
<img src="<?= base_url('uploads/icon/col_2_10.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'col_2_9.html' , 'selected_set_<?=$_GET['id']?>_3' , 'col_2_9.png' );">
<img src="<?= base_url('uploads/icon/col_2_9.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_3' , 'col_2_8.html' , 'selected_set_<?=$_GET['id']?>_3' , 'col_2_8.png' );">
<img src="<?= base_url('uploads/icon/col_2_8.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			</tr>
</table>
</div>
</td>
</tr>

</table>
</div>
</td>
</tr>



<!------------------------------------------------------------------------>





<tr style="display:none;" class="too" id="row4_<?=$_GET['id']?>">
<td style="width:100%;">
<div style="width:100%; ">
<table style="width:100%;" >
<tr style="border-bottom:0.5px solid #fff; ">

<td style=" width:100%; padding:2px;   ">
<div  style="width:100%; overflow:auto;" >
<table style=" " id="">
<tr id="selected_set_<?=$_GET['id']?>_4">
</tr>
</table>
</div>
</td>
</tr>
<tr>


<td style="width:100%;">
<div id="scroll_<?=$_GET['id']?>_4" style=" padding:5px; width:100%;  overflow:auto; " >
<table style="  " id="">
<tr>
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'col_12_1.html' , 'selected_set_<?=$_GET['id']?>_4' , 'advt.png' );">
<img src="<?= base_url('uploads/icon/advt.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
 
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'rashifal_1.html' , 'selected_set_<?=$_GET['id']?>_4' , 'rashifal_1.png' );">
<img src="<?= base_url('uploads/icon/rashifal_1.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'missing1.html' , 'selected_set_<?=$_GET['id']?>_4' , 'missing1.jpg' );">
<img src="<?= base_url('uploads/icon/missing1.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'ad14.html' , 'selected_set_<?=$_GET['id']?>_4' , 'ad14.jpg' );">
<img src="<?= base_url('uploads/icon/ad14.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'ad13.html' , 'selected_set_<?=$_GET['id']?>_4' , 'ad13.jpg' );">
<img src="<?= base_url('uploads/icon/ad13.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'ad10.html' , 'selected_set_<?=$_GET['id']?>_4' , 'ad10.jpg' );">
<img src="<?= base_url('uploads/icon/ad10.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'ad9.html' , 'selected_set_<?=$_GET['id']?>_4' , 'ad9.jpg' );">
<img src="<?= base_url('uploads/icon/ad9.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'ad4.html' , 'selected_set_<?=$_GET['id']?>_4' , 'ad4.jpg' );">
<img src="<?= base_url('uploads/icon/ad4.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'ad3.html' , 'selected_set_<?=$_GET['id']?>_4' , 'ad3.jpg' );">
<img src="<?= base_url('uploads/icon/ad3.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'ad2.html' , 'selected_set_<?=$_GET['id']?>_4' , 'ad2.jpg' );">
<img src="<?= base_url('uploads/icon/ad2.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'ad1.html' , 'selected_set_<?=$_GET['id']?>_4' , 'ad1.jpg' );">
<img src="<?= base_url('uploads/icon/ad1.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'col_3_8.html' , 'selected_set_<?=$_GET['id']?>_4' , 'col_3_8.png' );">
<img src="<?= base_url('uploads/icon/col_3_8.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'col_3_7.html' , 'selected_set_<?=$_GET['id']?>_4' , 'col_3_7.png' );">
<img src="<?= base_url('uploads/icon/col_3_7.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'col_3_6.html' , 'selected_set_<?=$_GET['id']?>_4' , 'col_3_6.png' );">
<img src="<?= base_url('uploads/icon/col_3_6.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'col_3_5.html' , 'selected_set_<?=$_GET['id']?>_4' , 'col_3_5.png' );">
<img src="<?= base_url('uploads/icon/col_3_5.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'col_2_12.html' , 'selected_set_<?=$_GET['id']?>_4' , 'col_2_12.png' );">
<img src="<?= base_url('uploads/icon/col_2_12.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'col_2_11.html' , 'selected_set_<?=$_GET['id']?>_4' , 'col_2_11.png' );">
<img src="<?= base_url('uploads/icon/col_2_11.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'col_94.html' , 'selected_set_<?=$_GET['id']?>_4' , 'col_94.png' );">
<img src="<?= base_url('uploads/icon/col_94.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'col_93.html' , 'selected_set_<?=$_GET['id']?>_4' , 'col_93.png' );">
<img src="<?= base_url('uploads/icon/col_93.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'col_92.html' , 'selected_set_<?=$_GET['id']?>_4' , 'col_92.png' );">
<img src="<?= base_url('uploads/icon/col_92.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'col_4_9.html' , 'selected_set_<?=$_GET['id']?>_4' , 'col_4_9.png' );">
<img src="<?= base_url('uploads/icon/col_4_9.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'col_4_8.html' , 'selected_set_<?=$_GET['id']?>_4' , 'col_4_8.png' );">
<img src="<?= base_url('uploads/icon/col_4_8.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'col_4_6.html' , 'selected_set_<?=$_GET['id']?>_4' , 'col_4_6.png' );">
<img src="<?= base_url('uploads/icon/col_4_6.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'col_12.html' , 'selected_set_<?=$_GET['id']?>_4' , 'col_12.png' );">
<img src="<?= base_url('uploads/icon/col_12.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'col2_11.html' , 'selected_set_<?=$_GET['id']?>_4' , 'col2_11.png' );">
<img src="<?= base_url('uploads/icon/col2_11.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'col2_10.html' , 'selected_set_<?=$_GET['id']?>_4' , 'col2_10.png' );">
<img src="<?= base_url('uploads/icon/col2_10.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'startq.html?s=6' , 'selected_set_<?=$_GET['id']?>_4' , 'start_6.png' );">
<img src="<?= base_url('uploads/icon/start_6.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'startq.html?s=5' , 'selected_set_<?=$_GET['id']?>_4' , 'start_5.png' );">
<img src="<?= base_url('uploads/icon/start_5.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'startq.html?s=4' , 'selected_set_<?=$_GET['id']?>_4' , 'start_4.png' );">
<img src="<?= base_url('uploads/icon/start_4.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'startq.html?s=3' , 'selected_set_<?=$_GET['id']?>_4' , 'start_3.png' );">
<img src="<?= base_url('uploads/icon/start_3.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'startq.html?s=2' , 'selected_set_<?=$_GET['id']?>_4' , 'start_2.png' );">
<img src="<?= base_url('uploads/icon/start_2.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'startq.html?s=1' , 'selected_set_<?=$_GET['id']?>_4' , 'start_1.png' );">
<img src="<?= base_url('uploads/icon/start_1.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'col_3_4.html' , 'selected_set_<?=$_GET['id']?>_4' , 'col_3_4.png' );">
<img src="<?= base_url('uploads/icon/col_3_4.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'col_3_3.html' , 'selected_set_<?=$_GET['id']?>_4' , 'col_3_3.png' );">
<img src="<?= base_url('uploads/icon/col_3_3.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'col_3_2.html' , 'selected_set_<?=$_GET['id']?>_4' , 'col_3_2.png' );">
<img src="<?= base_url('uploads/icon/col_3_2.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'col_3_1.html' , 'selected_set_<?=$_GET['id']?>_4' , 'col_3_1.png' );">
<img src="<?= base_url('uploads/icon/col_3_1.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'col_6_9.html' , 'selected_set_<?=$_GET['id']?>_4' , 'col_6_9.png' );">
<img src="<?= base_url('uploads/icon/col_6_9.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'col_6_8.html' , 'selected_set_<?=$_GET['id']?>_4' , 'col_6_8.png' );">
<img src="<?= base_url('uploads/icon/col_6_8.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'col_2_10.html' , 'selected_set_<?=$_GET['id']?>_4' , 'col_2_10.png' );">
<img src="<?= base_url('uploads/icon/col_2_10.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'col_2_9.html' , 'selected_set_<?=$_GET['id']?>_4' , 'col_2_9.png' );">
<img src="<?= base_url('uploads/icon/col_2_9.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_3_<?=$_GET['id']?>_4' , 'col_2_8.html' , 'selected_set_<?=$_GET['id']?>_4' , 'col_2_8.png' );">
<img src="<?= base_url('uploads/icon/col_2_8.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			</tr>
</table>
</div>
</td>
</tr>

</table>
</div>
</td>
</tr>






</table>

</div>







</div>




