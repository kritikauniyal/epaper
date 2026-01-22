 <style>
    .cate_down label {
		  color:#000;
        font-size: 13px;
        cursor: pointer;
		 background-color:#DEE3E9;
		
		 margin-left:4px;
	padding:3px 6px;
	
	border-radius:30px; 
	color:#000; 
	line-height:2.3;
	cursor:pointer;
	font-weight:600;
	display:inline;
		 box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.2);
      }  

      .cate_down input[type="radio"]:checked+label {
		  color:#fff;
		  background-color:#455A6B;
      }
	  
 .Cat_op {
	 overflow: auto;
}

.Cat_op ul {
	margin:0px; 
	padding:0px;
  list-style: none;
  white-space: nowrap;
 
 }
 
 
.Cat_op ul li {
	text-decoration:none;
  display: inline-block;
}

 
 </style>
  
    <link rel="stylesheet" href="<?=base_url('uploads')?>/css/style.css">
	  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

 



<div style="   background-color:#555c58; padding:5px; width:100%; height:115px;  ">
  <div class="" style="max-width:1000000px; height:100%; overflow:auto;">
  
  <table style="height:100%;">
 
 <tr id="sanket_img">
 
 </tr>
 
 </table>
 </div>
 </div>
  <div class="" style="flex:1; overflow:auto;  padding:0px; margin:0px;  ">
  
  
  
  
  <div class="Cat_op" style="padding:4px;">
<ul>


<li style="padding:1px 6px; ">

<label onclick="Loadthemex('a');" class="list">
 
 <label id="fdg"  for="radio1" style="border-radius:4px; padding:1px 6px; border:1px solid #000; "><span   onclick="" >Blocks</span></label>
 
</label>

</li>
	
<li style="padding:1px 6px; ">

<label onclick="Loadthemex('1');" class="list">
 
 <label id="fdg"  for="radio2" style="border-radius:4px; padding:1px 6px; border:1px solid #000; "><span   onclick="" >Top Headlines</span></label>
 
</label>

</li>
	
<li style="padding:1px 6px; ">

<label onclick="Loadthemex('2');" class="list">
 
 <label id="fdg"  for="radio10" style="border-radius:4px; padding:1px 6px; border:1px solid #000; "><span   onclick="" >Short News</span></label>
 
</label>

</li>
	
<li style="padding:1px 6px; ">

<label onclick="Loadthemex('ad');" class="list">
 
 <label id="fdg"  for="radio11" style="border-radius:4px; padding:1px 6px; border:1px solid #000; "><span   onclick="" >Advt.</span></label>
 
</label>

</li>
	
<li style="padding:1px 6px; ">

<label onclick="Loadthemex('rashi');" class="list">
 
 <label id="fdg"  for="radio12" style="border-radius:4px; padding:1px 6px; border:1px solid #000; "><span   onclick="" >Rashifal</span></label>
 
</label>

</li>
	</ul>



</div>

 
 
 <div class="sd" id="relatedx" style="width:100%;  background-color:#f2f2f2;  min-height:70px; padding:3px; max-width:1000000000px; overflow:auto;">

	</div>	</div>		
			 
		<script>
		
 		document.querySelector('#fdg').click();
		
		 var   gj = '';
   		     var  gjx = '';
	var gjx = JSON.parse(gjx);



    

		  for(var ip = 0; ip < gj; ip++){
			  
			   
		    var df = gjx[ip];
			  
			  
			  
            var n = df.split(",");
			  var f = 
	"<div style='padding-right:8px; position:relative;' class='"+n[2]+"' id='"+n[1]+"' onclick='Nset(this.id , this.className,2)'> <div style='position:absolute;   font-size:7px;  top:5px; right:10px; text-align:center;'><label style='background-color:#f51448; padding:3px 6px; border-radius:5px;   color:#fff;'><i class='fa fa-close'></i></label></div><img  src='"+n[0]+"' style='max-height:60px; max-width:80px;'></div>";
	
	
	
			    var row = document.getElementById('sanket_img');
				
				var rowCount = $("#sanket_img td").length;
				 
  var x = row.insertCell(rowCount);
  x.innerHTML = f;
   }
   
   
   
   
   
   
   
 
   
		
function Nset(a,b,c){
 var df = Math.floor(Math.random() * 1000000000);
 	var onev = a+","+b+","+c+","+df;
	
  
  
	//News_set('',a,'',b,c);
	

	if(c == 1){
		
 News_set(a, b ,df);
	var f = 
	"<div id='df_"+df+"' class='a_a_"+(df)+"' style='padding-right:8px; position:relative;' onclick='Nset(this.id , this.className,2)' ><div style='position:absolute; padding-left:10px;  font-size:7px;  top:5px; right:10px; text-align:center; '><label style='background-color:#f51448; padding:3px 6px;   border-radius:5px; color:#fff;'><i class='fa fa-close'></i></label></div> <img onclick='' src='img4/"+b+"' style='max-height:100px; max-width:120px;'></div>";
	
	
	
			    var row = document.getElementById('sanket_img');
				
				var rowCount = $("#sanket_img td").length;
				 
  var x = row.insertCell(rowCount);
  x.innerHTML = f;
	}
		if(c == 2){
			Hello(a,b);
		 var w = document.getElementById(a); 
		w.remove();
		
	}
	
	
}
 function Loadthemex(id) {
  				document.getElementById('relatedx').style.display = 'none';

			
  			  $.ajax({
				url:"<?=base_url()?>/Editor/pc_news_cate",
				type:"get",
				data:{ids:id, box:""},
				success:function(data){
				 $('#relatedx').html(data);
  		document.getElementById('relatedx').style.display = 'block';
				}
			})

}

</script>	
		