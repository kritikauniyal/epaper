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
<div style="width:100%; ">
<table style="width:100%;">
<tr>


<td style="text-align:left; width:20%; padding:2px; ">
<div style=" padding:2px;">

<address    style="  padding:2px; margin:0px;  line-height:1.2;    ">
  <div class="sd" style="  ">
  <div>
     <div class="" id="txt_727635" onClick="Sds(this.id);" onBlur="Sds2(this.id);" spellcheck="false"  style="text-align:left; font-family: 'Akshar', sans-serif;    margin-bottom:2px; font-size:12px; ">पेज संख्या : 01</div>
	    <div class="" id="txt_9222981" onClick="Sds(this.id);" onBlur="Sds2(this.id);" spellcheck="false"  style="text-align:left; font-family: 'Akshar', sans-serif;    margin-bottom:2px; font-size:12px;">मूल्य  : 02/-</div>
 							    <div class="" id="txt_294472" onClick="Sds(this.id);" onBlur="Sds2(this.id);" spellcheck="false"  style="text-align:left; font-family: 'Akshar', sans-serif;   font-size:12px;">Fri, 16 Jan 2026</div>
  </div> </div></address>
</div>

</td>


<td style="text-align:center;  padding:2px 4px;  width:60%;"> 
<div style="">
 <div class="edit"  id="txt_1"  spellcheck="false"  style=" padding:1px; padding-top:10px; ">Channel Name</div>
   
  
  
 <div class="edit"  id="txt_9644371" onClick="Sds(this.id);" onBlur="Sds2(this.id);" spellcheck="false"  style=" padding:0px;   color:#000; font-family: 'Akshar', sans-serif;  text-align:center;  margin:0px; margin-top:1px; padding:0px;  font-size:16px;">इंदरगढ़ > दतिया > ग्वालियर > भिंड > मोरेना </div>
</div>
</td>
<td style="text-align:center; width:20%; padding:2px; vertical-align:bottom;"> 
<img src="img2/bana.jpg" style="width:100%; border:1.5px solid #999; max-height:80px; " id="img_2540" onClick="Selecta(this.id)">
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

  words[i] = '<span id="ww_s'+i+'"  onClick="Sds(this.id);" onBlur="Sds2(this.id);" style="font-size:45px;" class="sanki ' + colorClass + '">' + words[i] + '</span>';
}

colorfulText.innerHTML = words.join(' ');
}
 
 </script>