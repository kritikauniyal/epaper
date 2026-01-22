 
 <style>

.parent_cal_1602253{



    :root {
        --font-base: 8px;
        --font-small:8px;
        --img-size: 20px;
        --border-color: #ccc;
        --bg-color: #f8f9fa;
    }

         
        .calendar {
             background: white;
            
            overflow: hidden;
             width: 100%;
        }
        
        .cal-header-box {
			
		
             color: white;
            display: flex;
            align-items: center;
            font-weight: bold;
           
            text-align: center;
        }
        
        .month-year {
			line-height:1;
             font-size: 16px;
            font-weight: bold;
         }
        
        .hindi-month {
			line-height:1;
            font-size: 15px;
         }
        
        .weekdays {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
         }
        
        .weekday {
			 font-size: 12px;
            padding: 2px;
			font-family: 'Teko', sans-serif;
            text-align: center;
            font-weight: bold;
            color: #222;
             
        }
        
        .days {
            display: grid;
			
			

            grid-template-columns: repeat(7, 1fr);
        }
        
        .day {
			border:1px solid #444;
             aspect-ratio: 1.3;
            display: flex;
             flex-direction: column;
            align-items: center;
            justify-content: center;
            cursor: pointer;
             position: relative;
            font-size: 28px;
font-family: 'Teko', sans-serif;
			margin:0px;
 	line-height:1;
			
		


        }
        
        
        
        .day.today {
            background: linear-gradient(135deg, #ff9933, #ff6600);
            color: white;
            font-weight: bold;
        }
        
        .day.festival {
            color: #dc3545;
             font-weight: bold;
        }
        
        .day.holiday {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            font-weight: bold;
        }
        
        .festival-name {
            font-size: 5px;
            position: absolute;
            bottom: 2px;
            left: 50%;
             transform: translateX(-50%);
             color: black;
			 font-size:8px;
            padding: 1px 1px;
            border-radius: 2px;
            white-space: nowrap;
            max-width: 95%;
            overflow: hidden;
        }
        
        .legend {
            padding: 15px;
            display: flex;
            justify-content: space-around;
            font-size: 12px;
            background: #f8f9fa;
        }
        
        .legend-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }
        
        .festival-dot { background: #dc3545; }
        .holiday-dot { background: #28a745; }
        .today-dot { background: #ff9933; }
		


.page-layout {
  display: grid;
  grid-template-columns: 1fr 3fr 1fr;
  gap: 1px;
   
  align-items: start;
}

 .calendar-layout {
     height: 100%;        
 }

 .ads {
  display: flex;
  flex-direction: column;
  gap: 4px;
   overflow-y: auto;
}

.ad {
  background: #f3f3f3;
  height: 120px;
  border-radius: 6px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: bold;
}

 
 

.fest_tb tr {
	border-top:1px solid #eee;
}
.fest_tb td{
	font-weight:bold;
	font-size:6px;
	padding:2px;
 }

.date_name{
	font-size:8px;
	width:16px; height:16px;
	display:flex; 
	color:#fff;
	justify-content:center;
	align-items:center;
background: #918c1d;
background: radial-gradient(circle, rgba(145, 140, 29, 1) 0%, rgba(110, 84, 38, 1) 100%);
	border-radius:50%;
}



 
     .week_style_box{
		 position:absolute; top:0px; width:100%; height:100%; 
		 display:flex; font-size:16px; color:#fff;
		 font-family: 'Teko', sans-serif;
		 
		 text-align:center;   align-items:center;
	 }
	 
	 
	 
	 .week_img{
		 aspect-ratio:1.5; width:100%;
	 }
	 
	 
	 
	 }
</style>

<div class="parent_cal_1602253">

    <!-- Aries -->
	
	<div>
	
	
			
			
			 <div class="calendar" style="padding:0px; width:100%;

background: #f7f4e9;
background: radial-gradient(circle, rgba(247, 244, 233, 1) 0%, rgba(245, 234, 179, 1) 100%);


  border:1px solid #333;    ">
  <div style="

 background: #e39117;
background: radial-gradient(circle, rgba(227, 145, 23, 1) 0%, rgba(166, 28, 92, 1) 100%);

">
          <div class="cal-header-box">
            <div style="position:relative;">
  					<img src="img2/calender/hori_1.png" style="aspect-ratio:6.5; width: 100%;">
					
					
					<div style="position:absolute;  display: grid;
              grid-template-columns: 2fr 1.5fr 2fr;

padding:0px 8%; 
 align-items:center; top:0px; height:0px; width:100%; height:100%; ">
		
		
		
		<div style=" align-items:center; 
  font-weight:normal;   color:#fff; text-align:left;">
		   <label style="font-family: 'Teko', sans-serif;   font-size:36px; font-weight:normal; " class="month-year" id="monthYear_1602253"></label>
            </div>
				


				<div style=" align-items:center;   height:100%; 
 text-align:center; font-weight:normal;    color:#fff;  ">
<div style="width:100%;position:relative; display:flex;  align-items:center; height:100%; ">
			<img src="img2/calender/day_normal.png"  style="width:100%; height:80%; padding:4px;" >
						<div style="position:absolute; display:flex; align-items:center; top:0px; left:0px; width:100%; height:100%; ">
						<div style=" width:100%; color:brown; padding-top:2px;  line-height:1; text-align:center; font-family: 'Teko', sans-serif; font-size:40px;" id="calender_year_1602253">2026</div>
</div>
			</div>
		 </div>
		 
		 
		 
		 
		
		<div style=" align-items:center; font-weight:normal;    color:#fff; text-align:right;">

			<label style="  font-size:22px;">(<label style=" font-family: 'Teko', sans-serif; font-size:36px;    " class="hindi-month" id="hindiMonth_1602253"></label>)</label>
		 </div>
		
		</div>
		
		
		
					</div>
</div>


      
        
        <div class="weekdays">
            
			<div class="weekday">
			
			<div style="width:100%;position:relative;">
			<img src="img2/calender/day_1.png" class="week_img" >
			<div class="week_style_box">
			<div style="width:100%; text-align:center;">रवि</div>
			</div></div>
			
			</div>
			
			
			
            <div class="weekday">
			
				<div style="width:100%;position:relative;">
			<img src="img2/calender/day_1.png" class="week_img" >
			<div class="week_style_box">
			<div style="width:100%; text-align:center;">सोम</div>
			</div></div>
			
			
</div>
			
			
			
			
            <div class="weekday">
				<div style="width:100%;position:relative;">
			<img src="img2/calender/day_1.png"  class="week_img">
			<div class="week_style_box">
			<div style="width:100%; text-align:center;">मंगल</div>
			</div></div>
			
			
			</div>
			
			
			
            <div class="weekday">
			
			<div style="width:100%;position:relative;">
			<img src="img2/calender/day_1.png" class="week_img">
			<div class="week_style_box">
			<div style="width:100%; text-align:center;">बुध</div>
			</div></div>
			
			</div>
			
			
            <div class="weekday">
			
			<div style="width:100%;position:relative;">
			<img src="img2/calender/day_1.png" class="week_img">
			<div class="week_style_box">
			<div style="width:100%; text-align:center;">गुरु</div>
			</div></div>
			</div>
			
			
			
			
            <div class="weekday">
			<div style="width:100%;position:relative;">
			<img src="img2/calender/day_1.png" class="week_img">
			<div class="week_style_box">
			<div style="width:100%; text-align:center;">शुक्र</div>
			</div></div>
			</div>
			
			
			
            <div class="weekday">
			
				<div style="width:100%;position:relative;">
			<img src="img2/calender/day_1.png" class="week_img" >
			<div class="week_style_box">
			<div style="width:100%; text-align:center;">शनि</div>
			</div></div>
			</div>
        </div>
		
		
		
		
		</div>
        
        <div class="days" id="daysGrid_1602253"></div>
        </div>
		
		
		
	</div>
	

 
</div>
  <script>
var cal_code = "1602253";
var yerrr = "2026";
var monnnn = "01";
	  generateCalendar(monnnn , yerrr,cal_code);

    </script>