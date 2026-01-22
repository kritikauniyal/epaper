<!DOCTYPE html>
<html lang="hi">
<head>
<meta charset="UTF-8">
<title>न्यूज़ ग्रंथ</title>

<style>
/* =====================
   PAGE SETUP
===================== */
@page {
    size: A4;
    margin: 10mm;
}

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 0;
    font-family: "Noto Serif Devanagari", serif;
    color: #000;
}

/* =====================
   HEADER
===================== */
.paper-header {
    margin-bottom: 10px;
}

.paper-header-top {
    display: table;
    width: 100%;
}

.paper-header-top > div {
    display: table-cell;
    vertical-align: middle;
}

.paper-logo img {
    width: 90px;
}

.paper-title {
    text-align: center;
}

.paper-name {
    font-size: 48px;
    font-weight: 900;
}

.paper-tagline {
    color: #c00;
    font-size: 14px;
    font-weight: 700;
}

.paper-meta {
    text-align: right;
    font-size: 12px;
}

/* Tricolor */
.tricolor {
    width: 100%;
    height: 6px;
    margin-top: 6px;
}

.tricolor span {
    display: inline-block;
    width: 33.33%;
    height: 6px;
}

.tricolor .saffron { background: #ff9933; }
.tricolor .white { background: #fff; border-top: 1px solid #ccc; border-bottom: 1px solid #ccc; }
.tricolor .green { background: #138808; }

/* =====================
   MAIN GRID
===================== */
.page {
    display: table;
    width: 100%;
    margin-top: 10px;
}

.main-news,
.side-news {
    display: table-cell;
    vertical-align: top;
}

.main-news {
    width: 68%;
    padding-right: 10px;
}

.side-news {
    width: 32%;
    padding-left: 10px;
}

/* =====================
   MAIN NEWS
===================== */
.main-news h1 {
    font-size: 26px;
    margin-bottom: 6px;
}

.main-news img {
    width: 100%;
    height: auto;
    margin: 6px 0;
}

.main-news .content {
    font-size: 14px;
    line-height: 1.6;
    text-align: justify;
}

/* =====================
   SIDE NEWS
===================== */
.side-news article {
    border-bottom: 1px solid #000;
    margin-bottom: 8px;
    padding-bottom: 6px;
}

.side-news h3 {
    font-size: 15px;
    margin: 0 0 4px 0;
}

.side-news p {
    font-size: 12px;
    line-height: 1.4;
    text-align: justify;
}

/* =====================
   BOTTOM NEWS
===================== */
.bottom-grid {
    margin-top: 12px;
    display: table;
    width: 100%;
}

.bottom-grid article {
    display: table-cell;
    width: 33.33%;
    padding: 6px;
    border-top: 2px solid #000;
}

.bottom-grid h4 {
    font-size: 14px;
    margin-bottom: 4px;
}

.bottom-grid p {
    font-size: 12px;
    line-height: 1.4;
    text-align: justify;
}
</style>
</head>

<body>

<div class="card-body p-0">
                <div class="editor-main-container" id="editorMainContainer"><div class="editor-container page-1 active" style="display: block;">
        <!-- Newspaper Header -->
        <div class="paper-header">
            <div class="paper-header-top">
                <!-- Logo -->
                <div class="paper-logo">
                    <img src="http://localhost/epaper/uploads/logo/logo.jpg" alt="News Granth Logo">
                </div>

                <!-- Title -->
                <div class="paper-title">
                    <div class="paper-name">न्यूज़ ग्रंथ</div>
                    <div class="paper-tagline">आपका अपना अख़बार</div>
                </div>

                <!-- Meta Info -->
                <div class="paper-meta">
                    <div>www.newsgranth.com</div>
                    <div>13 जनवरी 2026</div>
                    <div>पृष्ठ 1</div>
                </div>
            </div>

            <!-- Tricolor -->
            <div class="tricolor">
                <span class="saffron"></span>
                <span class="white"></span>
                <span class="green"></span>
            </div>
        </div>

        <!-- Newspaper Grid - No Gaps -->
        <div class="newspaper-grid">
            
        <div class="newspaper-columns">
            <div class="column-line"></div>
            <div class="column-line"></div>
            <div class="column-line"></div>
        </div>
    
            <div class="newspaper-content-area">
                
        <div class="news-article drop-zone draggable resizable resizable-container" data-type="news-article" data-news-id="6" data-col-span="1" data-page="1" data-index="0" id="news-1-0" style="position: relative; grid-column: span 1;">
            <div class="element-controls">
                <div class="control-btn" onclick="deleteElement(this.parentElement.parentElement)">
                    <i class="fas fa-times"></i>
                </div>
                <div class="control-btn" onclick="duplicateElement(this.parentElement.parentElement)">
                    <i class="fas fa-copy"></i>
                </div>
                <button class="resize-icon-btn" onclick="openResizeModal(this.parentElement.parentElement)">
                    <i class="fas fa-expand-alt"></i>
                </button>
                <button class="control-btn" onclick="changeColumnSpan(this.parentElement.parentElement)">
                    <i class="fas fa-columns"></i>
                </button>
            </div>
            
            
                <!-- First article - larger headline -->
                <h1 class="edit-area edit-headline text-left" contenteditable="true" data-type="headline">
                    शेरपुर-कन्हौली के बीच खत्म हुआ 2 साल का इंतजार, अब दौड़ेगी गाड़ियां, जानें जमीन अधिग्रहण का नया प्लान
                </h1>
                
                
                <div class="image-container resizable resizable-container" data-type="image">
                    <img src="http://localhost/epaper/uploads/news/ringroad.jpg" alt="शेरपुर-कन्हौली के बीच खत्म हुआ 2 साल का इंतजार, अब दौड़ेगी गाड़ियां, जानें जमीन अधिग्रहण का नया प्लान" class="edit-image draggable resizable-image">
                    <div class="resizable-handle"></div>
                </div>
                
                
                <div class="edit-area edit-content text-justify" contenteditable="true" data-type="content">
                    पटना रिंग रोड परियोजना का सबसे बड़ा रोड़ा अब हटने वाला है. शेरपुर से कन्हौली के बीच 177.65 एकड़ जमीन के अधिग्रहण को लेकर दो साल से चला आ रहा संकट समाप्त हो गया है.पथ निर्माण विभाग के प्रस्ताव पर वित्त विभाग ने जमीन अधिग्रहण के लिए 50 प्रतिशत राशि देने की सहमति दे दी है. अब कैबिनेट की मंजूरी के बाद किसानों को मुआवजा देकर अधिग्रहण की प्रक्रिया पूरी की जाएगी. इस पर कुल 290 करोड़ रुपये खर्च होंगे, जिसे केंद्र और राज्य सरकार मिलकर आधा-आधा वहन करेंगी.
                </div>
            
        </div>
    
        <div class="news-article drop-zone draggable resizable resizable-container" data-type="news-article" data-news-id="7" data-col-span="1" data-page="1" data-index="1" id="news-1-1" style="position: relative; grid-column: span 1;">
            <div class="element-controls">
                <div class="control-btn" onclick="deleteElement(this.parentElement.parentElement)">
                    <i class="fas fa-times"></i>
                </div>
                <div class="control-btn" onclick="duplicateElement(this.parentElement.parentElement)">
                    <i class="fas fa-copy"></i>
                </div>
                <button class="resize-icon-btn" onclick="openResizeModal(this.parentElement.parentElement)">
                    <i class="fas fa-expand-alt"></i>
                </button>
                <button class="control-btn" onclick="changeColumnSpan(this.parentElement.parentElement)">
                    <i class="fas fa-columns"></i>
                </button>
            </div>
            
            
                <!-- Regular article -->
                <h3 class="edit-area edit-headline text-left" contenteditable="true" data-type="headline">
                    आरसीपी सिंह खरमास बाद सीएम नीतीश की पार्टी JDU करेंगे ज्वाइन? जनसुराज नेता ने मुस्कुरा कर दिया बड़ा इशारा
                </h3>
                
                
                <div class="image-container resizable resizable-container" data-type="image">
                    <img src="http://localhost/epaper/uploads/news/rcpsingh.jpg" alt="आरसीपी सिंह खरमास बाद सीएम नीतीश की पार्टी JDU करेंगे ज्वाइन? जनसुराज नेता ने मुस्कुरा कर दिया बड़ा इशारा" class="edit-image draggable resizable-image">
                    <div class="resizable-handle"></div>
                </div>
                
                
                <div class="edit-area edit-content text-justify" contenteditable="true" data-type="content">
                    बिहार की सियासत में जनसुराज नेता आरसीपी सिंह के बड़े बयान के बाद हलचल तेज हो गई है. कयास लगाए जा रहे हैं कि वे खरमास के बाद सीएम नीतीश कुमार की पार्टी जेडीयू ज्वाइन कर सकते हैं. आज मीडियाकर्मियों की तरफ से सवाल किया गया कि पटेल परिवार का कहना है कि नीतीश और आरसीपी सिंह एक हो सकते हैं. इस पर आरसीपी सिंह ने कहा, हम दोनों तो एक ही हैं. हम उनके साथ 25 सालों तक रहे हैं. जितना हम उन्हें जानते हैं और वे मुझे जानते हैं, उतना कोई नहीं जानता.
                </div>
            
        </div>
    
        <div class="news-article drop-zone draggable resizable resizable-container" data-type="news-article" data-news-id="5" data-col-span="1" data-page="1" data-index="2" id="news-1-2" style="position: relative; grid-column: span 1;">
            <div class="element-controls">
                <div class="control-btn" onclick="deleteElement(this.parentElement.parentElement)">
                    <i class="fas fa-times"></i>
                </div>
                <div class="control-btn" onclick="duplicateElement(this.parentElement.parentElement)">
                    <i class="fas fa-copy"></i>
                </div>
                <button class="resize-icon-btn" onclick="openResizeModal(this.parentElement.parentElement)">
                    <i class="fas fa-expand-alt"></i>
                </button>
                <button class="control-btn" onclick="changeColumnSpan(this.parentElement.parentElement)">
                    <i class="fas fa-columns"></i>
                </button>
            </div>
            
            
                <!-- Regular article -->
                <h3 class="edit-area edit-headline text-left" contenteditable="true" data-type="headline">
                     कांग्रेस के दही-चूड़ा भोज में घटक दलों को न्योता नहीं, पार्टी के MLA भी नदारद, राजेश राम ने क्या कहा?
                </h3>
                
                
                <div class="image-container resizable resizable-container" data-type="image">
                    <img src="http://localhost/epaper/uploads/news/dahichura.jpg" alt=" कांग्रेस के दही-चूड़ा भोज में घटक दलों को न्योता नहीं, पार्टी के MLA भी नदारद, राजेश राम ने क्या कहा?" class="edit-image draggable resizable-image">
                    <div class="resizable-handle"></div>
                </div>
                
                
                <div class="edit-area edit-content text-justify" contenteditable="true" data-type="content">
                    कांग्रेस की तरफ से आज दही-चूड़ा भोज का आयोजन किया गया. लेकिन इस भोज में महागठबंधन के घटक दलों को न्योता नहीं दिया गया. इसके साथ ही कांग्रेस के विधायक भी नदारद रहे. ऐसे में यह बिहार की सियासत में बड़े उलटफेर का संकेत माना जा रहा है.

                </div>
            
        </div>
    
        <div class="news-article drop-zone draggable resizable resizable-container" data-type="news-article" data-news-id="4" data-col-span="1" data-page="1" data-index="3" id="news-1-3" style="position: relative; grid-column: span 1;">
            <div class="element-controls">
                <div class="control-btn" onclick="deleteElement(this.parentElement.parentElement)">
                    <i class="fas fa-times"></i>
                </div>
                <div class="control-btn" onclick="duplicateElement(this.parentElement.parentElement)">
                    <i class="fas fa-copy"></i>
                </div>
                <button class="resize-icon-btn" onclick="openResizeModal(this.parentElement.parentElement)">
                    <i class="fas fa-expand-alt"></i>
                </button>
                <button class="control-btn" onclick="changeColumnSpan(this.parentElement.parentElement)">
                    <i class="fas fa-columns"></i>
                </button>
            </div>
            
            
                <!-- Regular article -->
                <h3 class="edit-area edit-headline text-left" contenteditable="true" data-type="headline">
                    भोजपुरी सिंगर रितेश पांडेय ने छोड़ा प्रशांत किशोर का साथ, सोशल मीडिया पर लिखा भावुक पोस्ट
                </h3>
                
                
                <div class="image-container resizable resizable-container" data-type="image">
                    <img src="http://localhost/epaper/uploads/news/riteshpandey.jpg" alt="भोजपुरी सिंगर रितेश पांडेय ने छोड़ा प्रशांत किशोर का साथ, सोशल मीडिया पर लिखा भावुक पोस्ट" class="edit-image draggable resizable-image">
                    <div class="resizable-handle"></div>
                </div>
                
                
                <div class="edit-area edit-content text-justify" contenteditable="true" data-type="content">
                    प्रशांत किशोर की पार्टी जनसुराज को बड़ा झटका लगा है. बिहार चुनाव में पार्टी के लिए मैदान में उतरे भोजपुरी गायक और नेता रितेश पांडेय ने पार्टी से इस्तीफा दे दिया है. उन्होंने सोशल मीडिया प्लेटफॉर्म X पर पोस्ट कर इसकी जानकारी दी.रितेश पांडेय ने लिखा कि एक जिम्मेदार भारतीय होने के नाते उन्होंने जनसुराज से जुड़कर लोकतंत्र के महापर्व में हिस्सा लिया. चुनाव के नतीजे उनके पक्ष में नहीं रहे. इसके बावजूद उन्हें कोई अफसोस नहीं है. उन्होंने कहा कि मैंने अपना काम पूरी ईमानदारी से किया
                </div>
            
        </div>
    
        <div class="news-article drop-zone draggable resizable resizable-container" data-type="news-article" data-news-id="3" data-col-span="1" data-page="1" data-index="4" id="news-1-4" style="position: relative; grid-column: span 1;">
            <div class="element-controls">
                <div class="control-btn" onclick="deleteElement(this.parentElement.parentElement)">
                    <i class="fas fa-times"></i>
                </div>
                <div class="control-btn" onclick="duplicateElement(this.parentElement.parentElement)">
                    <i class="fas fa-copy"></i>
                </div>
                <button class="resize-icon-btn" onclick="openResizeModal(this.parentElement.parentElement)">
                    <i class="fas fa-expand-alt"></i>
                </button>
                <button class="control-btn" onclick="changeColumnSpan(this.parentElement.parentElement)">
                    <i class="fas fa-columns"></i>
                </button>
            </div>
            
            
                <!-- Regular article -->
                <h3 class="edit-area edit-headline text-left" contenteditable="true" data-type="headline">
                    देश में नई शिक्षा नीति लागू
                </h3>
                
                
                
                <div class="edit-area edit-content text-justify" contenteditable="true" data-type="content">
                    केंद्र सरकार ने नई शिक्षा नीति को लागू करने का निर्णय लिया है। इस नीति के तहत विद्यार्थियों को व्यावहारिक ज्ञान पर अधिक ध्यान दिया जाएगा। शिक्षा मंत्री ने कहा कि यह नीति भारत को ज्ञान का केंद्र बनाने में मदद करेगी। विशेषज्ञों का मानना है कि इससे रोजगार के नए अवसर पैदा होंगे।
                </div>
            
        </div>
    
        <div class="news-article drop-zone draggable resizable resizable-container" data-type="news-article" data-news-id="1" data-col-span="1" data-page="1" data-index="5" id="news-1-5" style="position: relative; grid-column: span 1;">
            <div class="element-controls">
                <div class="control-btn" onclick="deleteElement(this.parentElement.parentElement)">
                    <i class="fas fa-times"></i>
                </div>
                <div class="control-btn" onclick="duplicateElement(this.parentElement.parentElement)">
                    <i class="fas fa-copy"></i>
                </div>
                <button class="resize-icon-btn" onclick="openResizeModal(this.parentElement.parentElement)">
                    <i class="fas fa-expand-alt"></i>
                </button>
                <button class="control-btn" onclick="changeColumnSpan(this.parentElement.parentElement)">
                    <i class="fas fa-columns"></i>
                </button>
            </div>
            
            
                <!-- Regular article -->
                <h3 class="edit-area edit-headline text-left" contenteditable="true" data-type="headline">
                    दहेज हत्या मामले में महिला अभियुक्त को 7 वर्ष की सश्रम कारावास की सजा, 10 हजार रुपये जुर्माना
                </h3>
                
                
                
                <div class="edit-area edit-content text-justify" contenteditable="true" data-type="content">
                    छपरा जिले के मशरक थाना क्षेत्र में दर्ज दहेज हत्या के एक मामले में छपरा व्यवहार न्यायालय ने एक महिला अभियुक्त को दोषी करार देते हुए 7 वर्ष की सश्रम कारावास की सजा सुनाई है। साथ ही अदालत ने 10 हजार रुपए अर्थदंड भी लगाया है। अर्थदंड अदा नहीं करने पर 6 माह की अतिरिक्त सश्रम कारावास की सजा भुगतनी होगी।
                </div>
            
        </div>
    
        <div class="news-article drop-zone draggable resizable resizable-container" data-type="news-article" data-news-id="2" data-col-span="1" data-page="1" data-index="6" id="news-1-6" style="position: relative; grid-column: span 1;">
            <div class="element-controls">
                <div class="control-btn" onclick="deleteElement(this.parentElement.parentElement)">
                    <i class="fas fa-times"></i>
                </div>
                <div class="control-btn" onclick="duplicateElement(this.parentElement.parentElement)">
                    <i class="fas fa-copy"></i>
                </div>
                <button class="resize-icon-btn" onclick="openResizeModal(this.parentElement.parentElement)">
                    <i class="fas fa-expand-alt"></i>
                </button>
                <button class="control-btn" onclick="changeColumnSpan(this.parentElement.parentElement)">
                    <i class="fas fa-columns"></i>
                </button>
            </div>
            
            
                <!-- Regular article -->
                <h3 class="edit-area edit-headline text-left" contenteditable="true" data-type="headline">
                    अंकिता हत्याकांड
                </h3>
                
                
                
                <div class="edit-area edit-content text-justify" contenteditable="true" data-type="content">
                    अंकिता भंडारी हत्याकांड में शुरू से ही वीआईपी के नाम को लेकर लोग सीबीआई जांच की मांग कर रहे थे। वहीं, बीते दिनों वायरल ऑडियो वीडियो प्रकरण के बाद यह मांग और तेज हो गई थी। अब सीएम ने इस मामले में सीबीआई जांच की संस्तुति कर दी है।
                </div>
            
        </div>
    
            </div>
        </div>
    </div></div>
            </div>

</body>
</html>
