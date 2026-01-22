





<div id="add_rowr" class="full_row">




<div>
<table>
<tr>
<td><div class="row_txt">Row: 2</div></td>

<td  style=""> <div class="too_row sd td_col" id="too_row_<?=$_GET['id']?>_1" onclick="Layout_edit('sub_layout_<?=$_GET['id']?>'); Open_col('row1_<?=$_GET['id']?>' , this.id); Hover('hcol_<?=$_GET['id']?>_1');  b_News_set('col_6_<?=$_GET['id']?>_1'  , 'selected_set_<?=$_GET['id']?>_1' , 'b_6');" style="width:90px;">6</div> </td>
<td  style=""> <div class="too_row sd td_col" id="too_row_<?=$_GET['id']?>_2" onclick="Layout_edit('sub_layout_<?=$_GET['id']?>'); Open_col('row2_<?=$_GET['id']?>' , this.id);  Hover('hcol_<?=$_GET['id']?>_2');  b_News_set('col_6_<?=$_GET['id']?>_2'  , 'selected_set_<?=$_GET['id']?>_2' , 'b_6');" style="width:90px;">6</div> </td>



<td> <div style=" text-align:center; background-color:#fff; margin-left:40px;"> <i  onclick="M_Row_del('<?=$_GET['id']?>');" style="color:red; padding:3px; font-size:30px; cursor:pointer;" class="fa fa-trash"></i> </div> </td>
<td> <div style=" text-align:center; margin-left:30px; ">   <i  style="padding:3px; font-size:30px; color:#fff; font-weight:bold; cursor:pointer; " onclick="Rowup('sub_layout_<?=$_GET['id']?>');" class="fa fa-angle-up"></i> </div> </td>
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
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'col_12_1.html' , 'selected_set_<?=$_GET['id']?>_1' , 'advt.png' );">
<img src="<?= base_url('uploads/icon/advt.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>

 
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'col_98_small.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_98_small.PNG' );">
<img src="<?= base_url('uploads/icon/col_98_small.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'rashifal_3.html' , 'selected_set_<?=$_GET['id']?>_1' , 'rashifal_3.PNG' );">
<img src="<?= base_url('uploads/icon/rashifal_3.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'rashifal_2.html' , 'selected_set_<?=$_GET['id']?>_1' , 'rashifal_2.PNG' );">
<img src="<?= base_url('uploads/icon/rashifal_2.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'rashifal_1.html' , 'selected_set_<?=$_GET['id']?>_1' , 'rashifal_1.PNG' );">
<img src="<?= base_url('uploads/icon/rashifal_1.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'missing1.html' , 'selected_set_<?=$_GET['id']?>_1' , 'missing1.jpg' );">
<img src="<?= base_url('uploads/icon/missing1.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'col_94.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_94.PNG' );">
<img src="<?= base_url('uploads/icon/col_94.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'col_93.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_93.PNG' );">
<img src="<?= base_url('uploads/icon/col_93.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'col_92.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_92.PNG' );">
<img src="<?= base_url('uploads/icon/col_92.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'col_89.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_89.JPG' );">
<img src="<?= base_url('uploads/icon/col_89.JPG'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'col_88.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_88.JPG' );">
<img src="<?= base_url('uploads/icon/col_88.JPG'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'col_87.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_87.JPG' );">
<img src="<?= base_url('uploads/icon/col_87.JPG'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'col_86.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_86.JPG' );">
<img src="<?= base_url('uploads/icon/col_86.JPG'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'col_85.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_85.JPG' );">
<img src="<?= base_url('uploads/icon/col_85.JPG'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'col_84.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_84.JPG' );">
<img src="<?= base_url('uploads/icon/col_84.JPG'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'col_4_10.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_4_10.PNG' );">
<img src="<?= base_url('uploads/icon/col_4_10.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'col_4_9.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_4_9.PNG' );">
<img src="<?= base_url('uploads/icon/col_4_9.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'col_4_8.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_4_8.PNG' );">
<img src="<?= base_url('uploads/icon/col_4_8.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'col_4_6.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_4_6.PNG' );">
<img src="<?= base_url('uploads/icon/col_4_6.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'col_4_5.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_4_5.PNG' );">
<img src="<?= base_url('uploads/icon/col_4_5.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'col_13.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_13.png' );">
<img src="<?= base_url('uploads/icon/col_13.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'startq.html?s=6' , 'selected_set_<?=$_GET['id']?>_1' , 'start_6.png' );">
<img src="<?= base_url('uploads/icon/start_6.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'startq.html?s=5' , 'selected_set_<?=$_GET['id']?>_1' , 'start_5.png' );">
<img src="<?= base_url('uploads/icon/start_5.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'startq.html?s=4' , 'selected_set_<?=$_GET['id']?>_1' , 'start_4.png' );">
<img src="<?= base_url('uploads/icon/start_4.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'startq.html?s=3' , 'selected_set_<?=$_GET['id']?>_1' , 'start_3.png' );">
<img src="<?= base_url('uploads/icon/start_3.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'startq.html?s=2' , 'selected_set_<?=$_GET['id']?>_1' , 'start_2.png' );">
<img src="<?= base_url('uploads/icon/start_2.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'startq.html?s=1' , 'selected_set_<?=$_GET['id']?>_1' , 'start_1.png' );">
<img src="<?= base_url('uploads/icon/start_1.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'col_6_15.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_12_6.png' );">
<img src="<?= base_url('uploads/icon/col_12_6.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'col_6_14.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_12_5.png' );">
<img src="<?= base_url('uploads/icon/col_12_5.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'col_6_13.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_12_4.png' );">
<img src="<?= base_url('uploads/icon/col_12_4.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'col_6_12.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_12_3.png' );">
<img src="<?= base_url('uploads/icon/col_12_3.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'col_6_11.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_6_11.png' );">
<img src="<?= base_url('uploads/icon/col_6_11.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'col_6_10.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_6_10.png' );">
<img src="<?= base_url('uploads/icon/col_6_10.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'col_6_9.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_6_9.png' );">
<img src="<?= base_url('uploads/icon/col_6_9.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'col_6_8.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_6_8.png' );">
<img src="<?= base_url('uploads/icon/col_6_8.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'col_6_7.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_6_7.png' );">
<img src="<?= base_url('uploads/icon/col_6_7.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'col_2_8.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_6_6.png' );">
<img src="<?= base_url('uploads/icon/col_6_6.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'col_6_5.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_6_5.png' );">
<img src="<?= base_url('uploads/icon/col_6_5.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'col_6_4.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_6_4.png' );">
<img src="<?= base_url('uploads/icon/col_6_4.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'col_6_2.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_6_2.png' );">
<img src="<?= base_url('uploads/icon/col_6_2.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_1' , 'col_6_1.html' , 'selected_set_<?=$_GET['id']?>_1' , 'col_6_1.png' );">
<img src="<?= base_url('uploads/icon/col_6_1.png'); ?>" class="zoomimg" style=" height:70px;" >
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
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'col_12_1.html' , 'selected_set_<?=$_GET['id']?>_2' , 'advt.png' );">
<img src="<?= base_url('uploads/icon/advt.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
 
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'col_98_small.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_98_small.PNG' );">
<img src="<?= base_url('uploads/icon/col_98_small.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'rashifal_3.html' , 'selected_set_<?=$_GET['id']?>_2' , 'rashifal_3.PNG' );">
<img src="<?= base_url('uploads/icon/rashifal_3.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'rashifal_2.html' , 'selected_set_<?=$_GET['id']?>_2' , 'rashifal_2.PNG' );">
<img src="<?= base_url('uploads/icon/rashifal_2.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'rashifal_1.html' , 'selected_set_<?=$_GET['id']?>_2' , 'rashifal_1.PNG' );">
<img src="<?= base_url('uploads/icon/rashifal_1.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'missing1.html' , 'selected_set_<?=$_GET['id']?>_2' , 'missing1.jpg' );">
<img src="<?= base_url('uploads/icon/missing1.jpg'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'col_94.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_94.PNG' );">
<img src="<?= base_url('uploads/icon/col_94.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'col_93.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_93.PNG' );">
<img src="<?= base_url('uploads/icon/col_93.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'col_92.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_92.PNG' );">
<img src="<?= base_url('uploads/icon/col_92.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'col_89.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_89.JPG' );">
<img src="<?= base_url('uploads/icon/col_89.JPG'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'col_88.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_88.JPG' );">
<img src="<?= base_url('uploads/icon/col_88.JPG'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'col_87.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_87.JPG' );">
<img src="<?= base_url('uploads/icon/col_87.JPG'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'col_86.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_86.JPG' );">
<img src="<?= base_url('uploads/icon/col_86.JPG'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'col_85.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_85.JPG' );">
<img src="<?= base_url('uploads/icon/col_85.JPG'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'col_84.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_84.JPG' );">
<img src="<?= base_url('uploads/icon/col_84.JPG'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'col_4_10.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_4_10.PNG' );">
<img src="<?= base_url('uploads/icon/col_4_10.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'col_4_9.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_4_9.PNG' );">
<img src="<?= base_url('uploads/icon/col_4_9.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'col_4_8.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_4_8.PNG' );">
<img src="<?= base_url('uploads/icon/col_4_8.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'col_4_6.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_4_6.PNG' );">
<img src="<?= base_url('uploads/icon/col_4_6.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'col_4_5.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_4_5.PNG' );">
<img src="<?= base_url('uploads/icon/col_4_5.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'col_13.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_13.png' );">
<img src="<?= base_url('uploads/icon/col_13.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'startq.html?s=6' , 'selected_set_<?=$_GET['id']?>_2' , 'start_6.png' );">
<img src="<?= base_url('uploads/icon/start_6.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'startq.html?s=5' , 'selected_set_<?=$_GET['id']?>_2' , 'start_5.png' );">
<img src="<?= base_url('uploads/icon/start_5.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'startq.html?s=4' , 'selected_set_<?=$_GET['id']?>_2' , 'start_4.png' );">
<img src="<?= base_url('uploads/icon/start_4.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'startq.html?s=3' , 'selected_set_<?=$_GET['id']?>_2' , 'start_3.png' );">
<img src="<?= base_url('uploads/icon/start_3.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'startq.html?s=2' , 'selected_set_<?=$_GET['id']?>_2' , 'start_2.png' );">
<img src="<?= base_url('uploads/icon/start_2.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'startq.html?s=1' , 'selected_set_<?=$_GET['id']?>_2' , 'start_1.png' );">
<img src="<?= base_url('uploads/icon/start_1.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'col_6_15.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_12_6.png' );">
<img src="<?= base_url('uploads/icon/col_12_6.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'col_6_14.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_12_5.png' );">
<img src="<?= base_url('uploads/icon/col_12_5.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'col_6_13.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_12_4.png' );">
<img src="<?= base_url('uploads/icon/col_12_4.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'col_6_12.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_12_3.png' );">
<img src="<?= base_url('uploads/icon/col_12_3.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'col_6_11.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_6_11.png' );">
<img src="<?= base_url('uploads/icon/col_6_11.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'col_6_10.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_6_10.png' );">
<img src="<?= base_url('uploads/icon/col_6_10.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'col_6_9.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_6_9.png' );">
<img src="<?= base_url('uploads/icon/col_6_9.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'col_6_8.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_6_8.png' );">
<img src="<?= base_url('uploads/icon/col_6_8.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'col_6_7.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_6_7.png' );">
<img src="<?= base_url('uploads/icon/col_6_7.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'col_2_8.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_6_6.png' );">
<img src="<?= base_url('uploads/icon/col_6_6.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'col_6_5.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_6_5.png' );">
<img src="<?= base_url('uploads/icon/col_6_5.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'col_6_4.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_6_4.png' );">
<img src="<?= base_url('uploads/icon/col_6_4.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'col_6_2.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_6_2.png' );">
<img src="<?= base_url('uploads/icon/col_6_2.png'); ?>" class="zoomimg" style=" height:70px;" >
</div>
</td>
			
<td style="white-space: nowrap; ">
<div class="" style=" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  "  onclick="News_set('col_6_<?=$_GET['id']?>_2' , 'col_6_1.html' , 'selected_set_<?=$_GET['id']?>_2' , 'col_6_1.png' );">
<img src="<?= base_url('uploads/icon/col_6_1.png'); ?>" class="zoomimg" style=" height:70px;" >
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








</table>

</div>







</div>



