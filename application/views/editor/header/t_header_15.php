    <style>
 .color-1 {
  color: red;
}

.color-2 {
  color: blue;
}

.color-3 {
  color: green;
}

/* Add more color classes as needed */

 .sanki {
	  padding-left:3px;
	  padding-right:3px;
	  font-family: "Akshar", sans-serif; font-weight:bold;   text-align:center;  margin:0px;   line-height:1;
	  
 }
 
 </style>

<div style="">






 <div  class="sd" style="background-color:#fff;   overflow:hidden;  ">
<div style="width:100%; padding:2px 8px; ">
<table style="width:100%;">
<tr>


<td style="text-align:center; width:30%;  padding:0px; margin:0px; vertical-align:bottom;"> 
<img src="<?= base_url('uploads/icon/bana.jpg'); ?>" style="width:100%; border:1px solid #000; max-height:100px; " id="img_5908" onClick="Selecta(this.id)">
</td>

<td style="text-align:center;  padding:0px;  vertical-align:bottom;  width:70%;"> 
<div style="padding:2px; padding-top:10px;">
 <div class="edit"  id="txt_1"  spellcheck="false"  style=" padding:1px; ">Channel Name</div>
  <div  id="txt_5152032" onClick="Sds(this.id);" style=" padding:0px;   color:#555;   text-align:center;  margin:0px;   padding:0px;  font-size:7px;">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</div>

</div>


<div class="row" style="width:100%; padding:0px; border-bottom:1.5px solid #333; margin:0px; ">
 
<div class="col-6" style="width:50%;  background-color:#f21633;   border:none; padding:0px; margin:0px;">
 <div  style=" padding:0px;   text-align:left;  margin:0px;  padding:4px; "> <div class="edit"  id="txt_4829253" onClick="Sds(this.id);" onBlur="Sds2(this.id);" spellcheck="false"  style="   color:#fff;    text-align:left;  margin:0px;    font-size:8px;">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</div></div>

</div>
<div class="col-6" style="width:50%; border:none;  background-color:#4192cc;  padding:0px; margin:0px;">
 <div   style=" padding:0px;   text-align:left;  margin:0px;   padding:4px;"> <div class="edit"  id="txt_6301081" onClick="Sds(this.id);" onBlur="Sds2(this.id);" spellcheck="false"  style="  color:#fff;   text-align:left;  margin:0px;    font-size:8px;">Lorem Ipsum is simply dummy text of the printing and typesetting industry. </div></div>

</div>
 
</div>
</td>
 
</tr>

</table>

</div>

</div>





</div>
   
 <script>
 var colorfulText = document.getElementById('txt_1');
  if(colorfulText.innerHTML.length < 100){

var words = colorfulText.innerHTML.split(' ');

for (var i = 0; i < words.length; i++) {
  var colorClass = 'color-' + ((i % 3) + 1); // Change '3' to the desired number of colors

  words[i] = '<span id="ww_s'+i+'"  onClick="Sds(this.id);" onBlur="Sds2(this.id);" style="font-size:40px;" class="sanki ' + colorClass + '">' + words[i] + '</span>';
}

colorfulText.innerHTML = words.join(' ');
}
 
 </script>