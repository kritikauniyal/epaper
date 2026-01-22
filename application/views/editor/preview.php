


<style>

 .x2new{
        transform: scale(2,2);
    }

	.watermark_pre{
		display:none !important;
	}
	
	.bv_tab button{
		 border:none;
		padding:10px 20px;
		font-size:18px;
 box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);

		font-weight:bold;
		color:#fff;
	}
	
	.bv_tab td {
		 
	}

	.exportPDF {
		box-shadow: none !important;
	}

	.area_hover_select {
		box-shadow: none !important;
	}

	.click {
		background-color: transparent !important;
	}

	.page-listing {
		display: flex;
		flex-wrap: wrap;
		justify-content: center;
		gap: 12px;
	}

	.page-listing .col-lg-12 {
		flex: 0 0 auto;
	}

	.preview-back {
		position: fixed;
		top: 20px;
		left: 20px;
		z-index: 20;
		padding: 6px 10px;
		background: #1f2937;
		color: #fff;
		border: none;
		border-radius: 6px;
		cursor: pointer;
		box-shadow: 0 4px 8px rgba(0,0,0,0.2);
		font-size: 14px;
		line-height: 1;
	}

</style>









<div class="row" style="width:100%; height:100vh; margin:0px; padding:0px;">

<button style="max-width: 65px;" class="preview-back" onclick="goBackFromPreview();">Back</button>
 



<div class="col-lg-3 " style="margin:0px; padding:0px;">


</div>
<div class="col-lg-6 " style="margin:0px;   height:100%; padding:0px; ">
<div style="display:flex; flex-direction:column; height:100%; ">





<div style="flex:1; height:100%;  overflow:auto;">

<center>
<div class="row page-listing" style="width:100%; margin:0px; padding:0px;">

 
<div class="col-lg-12 col-12"   style="margin:0px; border-bottom:1px solid #fff; padding:0px; padding-top:10px; ">


<div style="text-align:center; margin-bottom:5px;">
<center><table>
<tr>
<td>
<label style="color:#000; display:none; background-color:rgba(244,244,244); border-radius:5px; padding:4px 6px;  font-size:16px;">1 Page 
<span style="display:none;">
&nbsp;
| &nbsp;
<input type="checkbox" name="type" value="pap_3454" checked /> Export
</span>

</label>
</td><td style="padding-left:5px;">
</td>
</tr>
</table></center>

</div>


<?php if (!empty($drafts)): ?>
	<?php foreach ($drafts as $index => $draft): ?>
	<div class="col-lg-12 col-12" style="margin:0px; border-bottom:1px solid #fff; padding:0px; padding-top:10px;">
		<div style="margin-bottom:30px; position:relative;">
			<div class="div_box">
				<div id="div_<?= $index ?>">
					<div style="margin:0px; position:relative; pointer-events:none; padding:0px; width:500px; text-align:center;" id="pap_<?= $index ?>" class="exportPDF Epap Epap_<?= $index ?>">
						<?= $draft['theme_html'] ?>
					</div>
				</div>
				<div class="sd page_no_class" style="position:absolute; color:#fff; font-weight:bold; background-color:rgba(0,0,0,0.5); border-radius:50%; right:70px; top:10px; width:40px; height:40px;">
					<?= $index + 1 ?>
				</div>
				<div class="sel_btn" style="position:absolute; width:100%; top:0px; left:0px; display:none; height:100%;">
					<div style="margin-top:180px; width:100%; text-align:center;">
						<button onclick="Addinarray(`div_<?= $index ?>`, this);" class="sel_btn_txt" style="width:220px; height:220px; border-radius:50%; padding:5px; font-size:54px; color:#fff; border:none; background-color:rgba(63,79,63,0.8);">Tap</button>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php endforeach; ?>
<?php else: ?>
	<div class="col-lg-12 col-12" style="padding:20px; color:#666;">No pages to preview.</div>
<?php endif; ?>
<div id="seq_btn" style="display:none; padding:8px 15px; background-color:#e1f4fa;">
<div  style="">
  <table class="bv_tab" style="width:100%;"><tr>
 <td style="width:20%;">
<button id="s_btn14" style="background-color:#eee; color:#000; border-radius:5px; width:100%;" onclick="Cancell();"><img src="<?= base_url('uploads/icon/ic_remove_black.png'); ?>" style="height:34px;"></button>
</td>

<td style="padding-left:10px; width:40%; ">
<button id="s_btn13" style="background-color:#eee; color:#000; border-radius:5px; width:100%;" onclick="Reset_seq();"><img src="<?= base_url('uploads/icon/reset_black.png'); ?>" style="height:34px;"> Reset</button>
  
</td>

<td style="width:40%; padding-left:10px;">
<button id="s_btn12" style=" background:#3e4142; border-radius:5px; width:100%;" onclick="Sequence();"><img src="<?= base_url('uploads/icon/tick_white.png'); ?>" style="height:34px;"> Convert</button>
 
</td>


</tr></table> 
</div></div>

	 
<div id="pdf_btn">




<div id="f_ready" style="position:relative; "  >
 <div class="sd "  onclick="Con_down();"  style=" cursor:pointer; width:100%;    box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2); z-index:0; color:#fff;  padding:8px;  font-size:32px; border:none;  background-color:#eb152e;  ">
 <table style="font-size:24px;  ">
<tr><td>
<img src="<?= base_url('uploads/icon/pdf_white.png'); ?>" style="height:44px;"></td><td>Generate PDF</td>
	</table>
	 
</div>
<button id="s_btn11" style="border:2px solid #fff; position:absolute; right:20px; top:-100%; padding:10px; color:#fff; background-color:#2faad4;" onclick="new_Sequence();"><img src="<?= base_url('uploads/icon/ic_edit_white.png'); ?>" style="height:34px;"> &nbsp; Page Sequence</button>


</div>



<div id="f_down"  style="display:none;" >
 <div class="sd " id="pointerblock" onclick="topFunction(); Con_down();"  style=" cursor:pointer; width:100%;  	  box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2); z-index:0; color:#fff;  padding:8px;  font-size:32px; border:none; background-color:#28a663;  ">
 <table style="font-size:24px;  ">
<tr><td>
<img src="<?= base_url('uploads/icon/ic_download_white.png'); ?>" style="height:44px;">
</td>
<td>Download PDF</td>
<td style="padding-left:5px;">
<div style="height:44px; padding:5px;"><img src="<?= base_url('uploads/icon/loading.gif'); ?>" id="pdf_load" style="height:100%; display:none;"></div>
</td>
	</table>
</div>
</div>

<div id="f_load"   style="display:none;" >
 <div class="sd "   style=" cursor:pointer; width:100%;  box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2); z-index:0; color:#fff;  padding:8px;  font-size:32px; border:none; background-color:#eee;  ">
 <table style="font-size:24px;  ">
<tr><td>
<div style="height:44px; padding:5px;"><img src="<?= base_url('uploads/icon/loading.gif'); ?>" style="height:100%; "></div>
</td><td style="color:#000;">Converting to PDF</td>
	</table>
</div>
</div>


</div>
 
        
        

		
<table  id="backbtn2" style="position:fixed; display:none;  background-color:#fff; border-radius:20px; bottom:20px; right:20px">
<tr id="f_load" style="display:none;" >
<td  style="float:right; ">
<div class="sd "   style=" cursor:pointer; width:100px; height:100px;	  box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2); z-index:0; color:#fff;  padding:5px;  font-size:32px; border:none; border-radius:50%; background-color:#fff;  ">

	<center><span><img src="<?= base_url('uploads/icon/loading.gif'); ?>"  style="width:35px; height:35px;"></span></center>


</div>
	
</td>

</tr>

<tr id="f_next" style="display:none;"  >
<td  style="float:right; ">
<div class="sd "  onclick="MakeDesign2(8);"  style=" cursor:pointer; width:100px; height:100px;	  box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2); z-index:0; color:#fff;  padding:5px;  font-size:32px; border:none; border-radius:50%; background-color:#1bab4d;  ">
<div style="font-size:26px;  "><i style="color:#fff;" class="fa fa-file-pdf-o" aria-hidden="true"></i><br><div style="font-size:14px;">Next</div>
	</div>
</div>
</td>
</tr>



 <tr>
  <td onclick="history.back();" style="display:none;float:right;">
 <div class="sd"   style=" ; cursor:pointer; width:100px; height:100px;	  box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2); z-index:0; color:#fff;  padding:15px;  font-size:40px; border:none; border-radius:50%; border:2px solid #fff; background-color:#075E54;  ">
	 <i class="fa fa-arrow-right"></i>
	</div>
  </td>
  
  
  </tr>
 <tr>
 
</tr>
</table>


	</div>
</div>


   
   </div>	


</div>	













<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

<script>
var seq = [];
var seqcode = [];
var ik = 1;
var sel_b = document.getElementsByClassName('sel_btn');
var sel_b_txt = document.getElementsByClassName('sel_btn_txt');

function goBackFromPreview() {
    if (document.referrer) {
        window.location.href = document.referrer;
        return;
    }
    window.location.href = "<?= site_url('Editor'); ?>";
}


function Cancell(){
	
	
	
	document.getElementById('pdf_btn').style.display = 'block';
	document.getElementById('seq_btn').style.display = 'none';
	Reset_seq();
	//document.getElementById('s_btn12').style.display = 'none';
	//document.getElementById('s_btn13').style.display = 'none';
	//document.getElementById('s_btn14').style.display = 'none';
	document.getElementById('s_btn11').style.display = 'block';
	
	for(var i = 0; i < sel_b.length; i++){
    sel_b[i].style.display = 'none';
 	}
	
	
}

function Reset_seq(){
	for(var i = 0; i < sel_b.length; i++){
    sel_b_txt[i].innerHTML = 'Tap';
	sel_b_txt[i].style.background = 'rgba(63,79,63,0.8)';
	
 	}
		seq = [];
seqcode = [];	
	ik = 1;
	

}

function new_Sequence(){
	Reset_seq();
	for(var i = 0; i < sel_b.length; i++){
    sel_b[i].style.display = 'block';
 	}
	document.getElementById('pdf_btn').style.display = 'none';
	document.getElementById('seq_btn').style.display = 'block';
	//document.getElementById('s_btn12').style.display = 'block';
	//document.getElementById('s_btn13').style.display = 'block';
	document.getElementById('s_btn11').style.display = 'none';
	//document.getElementById('s_btn14').style.display = 'block';
}

function Sequence(){
	
		var b_color = document.getElementsByClassName('div_box'); // get all elements
 
if(b_color.length != seq.length) {
   alert("Selection not complete.,1000")
   return;
}
	 seq.forEach(item => {
		 var s = document.getElementById(item).outerHTML;
		 seqcode.push(s);
	  
    });
	
	var pg = document.getElementsByClassName('page_no_class');
	for(var i = 0; i < b_color.length; i++){
		// b_color[i].appendChild(seqcode[i].cloneNode(false));


    b_color[i].innerHTML = seqcode[i];
	pg[i].innerHTML = i+1;
	
	
 	}
	
	 // get all elements
	for(var i = 0; i < sel_b.length; i++){
    sel_b[i].style.display = 'none';
 	}
	Reset_seq();

document.getElementById('pdf_btn').style.display = 'block';
	document.getElementById('seq_btn').style.display = 'none';
	/*
	document.getElementById('s_btn12').style.display = 'none';
	document.getElementById('s_btn13').style.display = 'none';
	document.getElementById('s_btn14').style.display = 'none';
	*/
	
	document.getElementById('s_btn11').style.display = 'block';
    }


function Addinarray(fd , btn){
	
	 
	if(btn.innerHTML == 'Tap'){
		seq.push(fd);
	 btn.innerHTML = ik;
	 btn.style.background = "rgba(50, 168, 125,0.8)";
	  ik++;
	}
	
}

//getPDF();


var waterm = document.getElementsByClassName('watermark_pre'); // get all elements

	                                    for(var i = 0; i < waterm.length; i++){
	                                 	waterm[i].style.display = "block";
										
										
										
	                                     }	
		
		
document.getElementById('exp_load').style.display = "none";


function Con_down(){
	

  if (confirm("Are you want to download Final PDF ?")) {
 Exp_down();
  } else {
    	
	document.getElementById('pdf_load').style.display = "none";
			 document.getElementById("pointerblock").style.pointerEvents = "auto";
  }

	
}

function Exp_down(){
	
				
	  document.getElementById("pointerblock").style.pointerEvents = "none";
		            document.getElementById('pdf_load').style.display = "block";
		
  		$.ajax({
				url:"<?= base_url('Editor/save_set'); ?>",
				type:"get",
				data:{user_id:"<?= isset($uid) ? $uid : '' ?>" , id:"<?= isset($ep_id) ? $ep_id : '' ?>"},
				success:function(data){
				var getData = $.parseJSON(data);
                
				if(getData.valid == 'yes'){
                  generatePDF();

			}
				else{
										alert('No Valid Plan,100');
						document.getElementById('pdf_load').style.display = "none";
			 document.getElementById("pointerblock").style.pointerEvents = "auto";
				}
				
				
				
	 
				}
			})
			
}




var array = []

  	function getPDF(){
		
		
				
		document.getElementById('f_ready').style.display = 'none';
		document.getElementById('f_load').style.display = 'block';

   setTimeout(function() {
				

var checkboxes = document.querySelectorAll('input[type=checkbox][name=type]:checked')

for (var i = 0; i < checkboxes.length; i++) {
  array.push(checkboxes[i].value)
}


MakeDesign(4);

 

if(array.length > 4){
	setTimeout(function() {
	MakeDesign2(8);
	}, 12000);
}


else{

	  setTimeout(function() {
	  

	
						
		document.getElementById('f_load').style.display = 'none';
document.getElementById('f_down').style.display = 'block';

			 
		
}, 15000);


}

}, 200);
	}
 
 












		
				
 async function generatePDF() {
  try {
    const { jsPDF } = window.jspdf;
    const pages = document.querySelectorAll('.exportPDF');

    if (pages.length === 0) {
            alert("⚠️ No content found to export.");
      return;
    }

    const pageWidthIn = 14;
    const pageHeightIn = 22;
    const pageWidth = pageWidthIn * 72;
    const pageHeight = pageHeightIn * 72;
    const pxToPt = 72 / 96;
    const pdf = new jsPDF({ unit: 'pt', format: [pageWidth, pageHeight], orientation: 'portrait' });

    for (let i = 0; i < pages.length; i++) {
      const page = pages[i];
		//  page.classList.add("x2new");

      const canvas = await html2canvas(page, {

 
        scale: 5,            // 🔹 Increase scale (higher = sharper text)
        useCORS: true,
        backgroundColor: '#ffffff', // 🔹 Prevent transparency blur
        logging: false,
      });

      // 🔹 Use PNG (lossless) instead of JPEG for sharper fonts
      const imgData = canvas.toDataURL('image/jpeg', 1.0);

      const imgWidth = canvas.width * pxToPt;
      const imgHeight = canvas.height * pxToPt;
      const scale = Math.min(pageWidth / imgWidth, pageHeight / imgHeight);
      const renderWidth = imgWidth * scale;
      const renderHeight = imgHeight * scale;
      const offsetX = (pageWidth - renderWidth) / 2;
      const offsetY = (pageHeight - renderHeight) / 2;

      if (i > 0) {
        pdf.addPage([pageWidth, pageHeight]);
      }

      pdf.addImage(imgData, 'JPG', offsetX, offsetY, renderWidth, renderHeight);
	 // page.classList.remove("x2new");

    }

          const blob = pdf.output('blob');
      const blobUrl = URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = blobUrl;
      a.download = "pdf_export.pdf";
      a.click();
    
  } catch (error) {
        console.error("PDF export failed:", error);
    alert("⚠️ PDF export failed. Please check the console for details.");
  }
}








function MakeDesign(tier){
	 for (let i = 0; i < Math.min(tier, array.length); i++) {
   
 //  alert(array.length+"/"+array[i]);
    $('#'+array[i]).addClass('x2new'); 
      html2canvas(document.getElementById(array[i]) ).then(function(canvas) {
     	canvas.getContext('2d');
	image = canvas.toDataURL('image/jpeg' ,5.0);
	document.getElementById(array[i]+'_a').src = image;		 
  
});
    $('#'+array[i]).removeClass('x2new'); 

	
 }
 
}


function MakeDesign2(tier){
	
 
 
 
	 for (let i = 4; i < Math.min(tier, array.length); i++) {
   
 //  alert(array.length+"/"+array[i]);
    $('#'+array[i]).addClass('x2new'); 
      html2canvas(document.getElementById(array[i]) ).then(function(canvas) {
     	canvas.getContext('2d');
	image = canvas.toDataURL('image/jpeg' ,5.0);
	document.getElementById(array[i]+'_a').src = image;		 
  
});
    $('#'+array[i]).removeClass('x2new'); 

	
 }
 
 
  setTimeout(function() {
 	
  document.getElementById('f_load').style.display = 'none';
 document.getElementById('f_down').style.display = 'block';
 
 			
}, 12000);
}





function ConvertPDF(){

		
			  setTimeout(function() {
 

			
var aarray = []
var checkboxes = document.querySelectorAll('input[type=checkbox][name=type2]:checked')

for (var i = 0; i < checkboxes.length; i++) {
  aarray.push(checkboxes[i].value)
}
	
	
	
	var HTML_Width = $(".img_one").width();
		var HTML_Height = $(".img_one").height();
		var top_left_margin = 5;
			var PDF_Width = HTML_Width+(top_left_margin*2);
		var PDF_Height = (PDF_Width*1.5)+(top_left_margin*2);
		var doc = new jsPDF('p', 'pt',  [PDF_Width, PDF_Height]);
		
		
		

 for (let i = 0; i < aarray.length; i++) {
   
  var image = document.getElementById(aarray[i]).src;
	
	  	var HTML_Width1 = $('#'+aarray[i]).width();
		var HTML_Height1 = $('#'+aarray[i]).height();
		var top_left_margin1 = 5;
			var PDF_Width1 = HTML_Width1+(top_left_margin1*2);
		var PDF_Height1 = (PDF_Width1*1.5)+(top_left_margin1*2);
			var canvas_image_width1 = HTML_Width1;
		var canvas_image_height1 = HTML_Height1;
		
	if([i] != 0){
	doc.addPage(PDF_Width1, PDF_Height1);
	}
	doc.addImage(image, 'JPG', top_left_margin1, top_left_margin1,canvas_image_width1,canvas_image_height1); 
		
		

	if([i] == aarray.length-1){
	  var iframe = document.createElement("a");
		document.body.appendChild(iframe);     
		iframe.href = doc.output('datauristring');
		iframe.download = "Epaper.pdf";
		iframe.click();
	}	
	
	
	
		
	document.getElementById('pdf_load').style.display = "none";
			 document.getElementById("pointerblock").style.pointerEvents = "auto";
			 
			   setTimeout(function() {
			 	 }, 3000);

 }

 
}, 4000);

	
}
</script>




