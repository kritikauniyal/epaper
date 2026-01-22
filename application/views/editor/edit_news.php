<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/interactjs/dist/interact.min.js" rel="preload">
<style>
    .newspaper-layout {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
        background: #f9f9f9;
        border: 1px solid #ddd;
        font-family: 'Georgia', 'Times New Roman', serif;
    }
    
    .newspaper-column {
        background: white;
        padding: 25px;
        border-radius: 4px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        border-left: 4px solid #333;
        min-height: 400px;
    }
    
    .draggable-item {
        padding: 15px;
        margin: 15px 0;
        background: #fff;
        border: 2px dashed #ccc;
        border-radius: 8px;
        transition: all 0.3s ease;
        position: relative;
    }
    
    .draggable-item:hover {
        border-color: #666;
        background: #f8f8f8;
    }
    
    .draggable-item .drag-handle {
        position: absolute;
        top: 5px;
        right: 10px;
        color: #666;
        cursor: move;
        z-index: 10;
    }
    
    .draggable-item .delete-btn {
        position: absolute;
        top: 5px;
        right: 35px;
        color: #dc3545;
        cursor: pointer;
        display: none;
        z-index: 10;
    }
    
    .draggable-item:hover .delete-btn {
        display: block;
    }
    
    .add-section-btn {
        background: #28a745;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 4px;
        cursor: pointer;
        margin: 10px 0;
        font-size: 14px;
    }
    
    .add-section-btn:hover {
        background: #218838;
    }
    
    .section-title {
        font-weight: bold;
        font-size: 18px;
        margin-bottom: 10px;
        color: #333;
        border-bottom: 2px solid #333;
        padding-bottom: 5px;
    }
    
    .column-header {
        text-align: center;
        font-size: 24px;
        font-weight: bold;
        margin-bottom: 20px;
        color: #333;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .news-date {
        text-align: center;
        color: #666;
        font-style: italic;
        margin-bottom: 20px;
    }
    
    .content-type {
        font-size: 12px;
        color: #999;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 5px;
    }
    
    /* Text content styling */
    .text-content-wrapper {
        position: relative;
        min-height: 200px;
        border: 1px solid transparent;
        padding: 10px;
    }
    
    .text-content-wrapper:hover {
        border: 1px dashed #007bff;
    }
    
    .text-content-wrapper.dragging {
        opacity: 0.7;
        border: 2px solid #007bff;
    }
    
    .text-resize-handle {
        position: absolute;
        bottom: 5px;
        right: 5px;
        width: 15px;
        height: 15px;
        cursor: se-resize;
        background: #007bff;
        border-radius: 50%;
        opacity: 0;
        transition: opacity 0.2s;
        z-index: 10;
    }
    
    .text-content-wrapper:hover .text-resize-handle {
        opacity: 0.7;
    }
    
    /* Image content styling */
    .image-content-wrapper {
        position: relative;
        min-height: 150px;
        border: 1px solid transparent;
        padding: 10px;
        background: #f8f9fa;
    }
    
    .image-content-wrapper:hover {
        border: 1px dashed #28a745;
    }
    
    .image-content-wrapper.dragging {
        opacity: 0.7;
        border: 2px solid #28a745;
    }
    
    .image-resize-handle {
        position: absolute;
        bottom: 5px;
        right: 5px;
        width: 15px;
        height: 15px;
        cursor: se-resize;
        background: #28a745;
        border-radius: 50%;
        opacity: 0;
        transition: opacity 0.2s;
        z-index: 10;
    }
    
    .image-content-wrapper:hover .image-resize-handle {
        opacity: 0.7;
    }
    
    .image-content-wrapper img {
        max-width: 100%;
        height: auto;
        display: block;
        margin: 0 auto;
        cursor: move;
    }
    
    /* Quote content styling */
    .quote-content-wrapper {
        position: relative;
        min-height: 150px;
        border: 1px solid transparent;
        padding: 10px;
    }
    
    .quote-content-wrapper:hover {
        border: 1px dashed #ffc107;
    }
    
    .quote-content-wrapper.dragging {
        opacity: 0.7;
        border: 2px solid #ffc107;
    }
    
    .quote-resize-handle {
        position: absolute;
        bottom: 5px;
        right: 5px;
        width: 15px;
        height: 15px;
        cursor: se-resize;
        background: #ffc107;
        border-radius: 50%;
        opacity: 0;
        transition: opacity 0.2s;
        z-index: 10;
    }
    
    .quote-content-wrapper:hover .quote-resize-handle {
        opacity: 0.7;
    }
    
    /* Content drag handles */
    .content-drag-handle {
        position: absolute;
        top: 5px;
        right: 5px;
        color: #666;
        cursor: move;
        background: white;
        padding: 2px 5px;
        border-radius: 3px;
        border: 1px solid #ddd;
        opacity: 0;
        transition: opacity 0.2s;
        z-index: 10;
    }
    
    .text-content-wrapper:hover .content-drag-handle,
    .image-content-wrapper:hover .content-drag-handle,
    .quote-content-wrapper:hover .content-drag-handle {
        opacity: 1;
    }
</style>

<form method="post" action="<?= base_url('editor/update'); ?>">
    <input type="hidden" name="news_id" value="<?= $news['id']; ?>">
    <input type="hidden" name="content" id="content">
    <input type="hidden" name="layout_data" id="layoutData">
    
    <div class="form-group mb-3">
        <input type="text" 
               name="title" 
               value="<?= $news['title']; ?>" 
               class="form-control" 
               placeholder="News Headline"
               style="font-size: 28px; font-weight: bold; text-align: center; border: none; border-bottom: 3px solid #333;">
    </div>
    
    <div class="news-date">
        <?= date('F j, Y'); ?>
    </div>
    
    <div class="newspaper-layout" id="newspaperContainer">
        <!-- Columns will be dynamically added here -->
    </div>
    
    <div class="mt-3 text-center">
        <button type="button" id="addColumnBtn" class="btn btn-outline-primary">
            <i class="fas fa-columns"></i> Add Column
        </button>
        <button type="button" id="addTextSectionBtn" class="btn btn-outline-success">
            <i class="fas fa-paragraph"></i> Add Text Section
        </button>
        <button type="button" id="addImageSectionBtn" class="btn btn-outline-info">
            <i class="fas fa-image"></i> Add Image Section
        </button>
        <button type="button" id="addQuoteSectionBtn" class="btn btn-outline-warning">
            <i class="fas fa-quote-right"></i> Add Quote
        </button>
    </div>
    
    <div class="mt-4 d-flex justify-content-between">
        <button type="button" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i>
            <a href="<?= base_url('editor'); ?>" style="text-decoration:none;color:inherit;">Back</a>
        </button>

        <button type="submit" class="btn btn-success btn-lg">
            <i class="fas fa-newspaper"></i> Publish Newspaper
        </button>
    </div>

</form>

<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.14.0/Sortable.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/interactjs/dist/interact.min.js"></script>

<script>
// Initialize Quill editor for text sections
var quillEditors = {};
var interactInstances = {};

// Default layout structure
var layoutData = {
    columns: [
        {
            id: 'col1',
            sections: [
                { 
                    id: 'section1', 
                    type: 'text', 
                    content: '<?= addslashes($news['content']); ?>',
                    title: 'Lead Story',
                    contentSize: { width: '100%', height: '300px' },
                    contentPosition: { x: 0, y: 0 }
                }
            ]
        },
        {
            id: 'col2',
            sections: [
                { 
                    id: 'section2', 
                    type: 'text', 
                    content: 'Additional news content goes here...',
                    title: 'Secondary News',
                    contentSize: { width: '100%', height: '250px' },
                    contentPosition: { x: 0, y: 0 }
                }
            ]
        }
    ]
};

// Initialize the newspaper layout
function initializeNewspaper() {
    const container = document.getElementById('newspaperContainer');
    container.innerHTML = '';
    
    layoutData.columns.forEach((column, colIndex) => {
        const columnDiv = document.createElement('div');
        columnDiv.className = 'newspaper-column';
        columnDiv.id = column.id;
        columnDiv.dataset.columnIndex = colIndex;
        
        const columnHeader = document.createElement('div');
        columnHeader.className = 'column-header';
        columnHeader.textContent = `Column ${colIndex + 1}`;
        columnDiv.appendChild(columnHeader);
        
        const columnContent = document.createElement('div');
        columnContent.className = 'column-content';
        columnContent.id = `column-content-${colIndex}`;
        columnDiv.appendChild(columnContent);
        
        // Add sections to column
        column.sections.forEach((section, sectionIndex) => {
            addSectionToColumn(columnContent, section, colIndex, sectionIndex);
        });
        
        // Make column sortable for sections
        new Sortable(columnContent, {
            group: 'sections',
            animation: 150,
            handle: '.drag-handle',
            ghostClass: 'drag-over',
            onEnd: function(evt) {
                updateLayoutData();
            }
        });
        
        container.appendChild(columnDiv);
    });
    
    // Make columns sortable between each other
    new Sortable(container, {
        group: 'columns',
        animation: 150,
        onEnd: function(evt) {
            updateLayoutData();
        }
    });
}

// Add a section to a column
function addSectionToColumn(column, section, colIndex, sectionIndex) {
    const sectionDiv = document.createElement('div');
    sectionDiv.className = 'draggable-item';
    sectionDiv.id = section.id;
    sectionDiv.dataset.sectionIndex = sectionIndex;
    sectionDiv.dataset.columnIndex = colIndex;
    sectionDiv.dataset.type = section.type;
    
    const dragHandle = document.createElement('div');
    dragHandle.className = 'drag-handle';
    dragHandle.innerHTML = '<i class="fas fa-arrows-alt"></i>';
    
    const deleteBtn = document.createElement('div');
    deleteBtn.className = 'delete-btn';
    deleteBtn.innerHTML = '<i class="fas fa-trash"></i>';
    deleteBtn.onclick = function(e) {
        e.stopPropagation();
        sectionDiv.remove();
        if (interactInstances[section.id]) {
            interactInstances[section.id].unset();
            delete interactInstances[section.id];
        }
        updateLayoutData();
    };
    
    const typeLabel = document.createElement('div');
    typeLabel.className = 'content-type';
    typeLabel.textContent = section.type.toUpperCase();
    
    const titleDiv = document.createElement('div');
    titleDiv.className = 'section-title';
    titleDiv.contentEditable = true;
    titleDiv.textContent = section.title || 'Section Title';
    titleDiv.oninput = function() {
        updateLayoutData();
    };
    
    const contentDiv = document.createElement('div');
    contentDiv.style.position = 'relative';
    
    if (section.type === 'text') {
        // Create text content wrapper
        const textWrapper = document.createElement('div');
        textWrapper.className = 'text-content-wrapper';
        textWrapper.id = `content-${section.id}`;
        
        // Set initial size if exists
        if (section.contentSize) {
            textWrapper.style.width = section.contentSize.width;
            textWrapper.style.height = section.contentSize.height;
        }
        
        // Add drag handle for text content
        const contentDragHandle = document.createElement('div');
        contentDragHandle.className = 'content-drag-handle';
        contentDragHandle.innerHTML = '<i class="fas fa-arrows-alt"></i>';
        
        // Add resize handle for text content
        const resizeHandle = document.createElement('div');
        resizeHandle.className = 'text-resize-handle';
        resizeHandle.innerHTML = '<i class="fas fa-expand-alt" style="font-size: 8px; color: white;"></i>';
        
        const editorDiv = document.createElement('div');
        editorDiv.className = 'text-editor';
        editorDiv.style.height = 'calc(100% - 20px)';
        textWrapper.appendChild(editorDiv);
        
        textWrapper.appendChild(contentDragHandle);
        textWrapper.appendChild(resizeHandle);
        contentDiv.appendChild(textWrapper);
        
        // Initialize Quill editor
        setTimeout(() => {
            quillEditors[section.id] = new Quill(editorDiv, {
                theme: 'snow',
                modules: {
                    toolbar: [
                        ['bold', 'italic', 'underline'],
                        [{ 'header': [1, 2, 3, false] }],
                        [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                        ['link', 'image'],
                        ['clean']
                    ]
                }
            });
            
            if (section.content) {
                quillEditors[section.id].root.innerHTML = section.content;
            }
            
            quillEditors[section.id].on('text-change', function() {
                updateLayoutData();
            });
        }, 100);
        
        // Initialize interact.js for the text content
        initializeContentInteract(textWrapper, section.id, 'text');
        
    } else if (section.type === 'image') {
        // Create image content wrapper
        const imageWrapper = document.createElement('div');
        imageWrapper.className = 'image-content-wrapper';
        imageWrapper.id = `content-${section.id}`;
        
        // Set initial size if exists
        if (section.contentSize) {
            imageWrapper.style.width = section.contentSize.width;
            imageWrapper.style.height = section.contentSize.height;
        }
        
        // Add drag handle for image content
        const contentDragHandle = document.createElement('div');
        contentDragHandle.className = 'content-drag-handle';
        contentDragHandle.innerHTML = '<i class="fas fa-arrows-alt"></i>';
        
        // Add resize handle for image content
        const resizeHandle = document.createElement('div');
        resizeHandle.className = 'image-resize-handle';
        resizeHandle.innerHTML = '<i class="fas fa-expand-alt" style="font-size: 8px; color: white;"></i>';
        
        const imageInput = document.createElement('input');
        imageInput.type = 'file';
        imageInput.accept = 'image/*';
        imageInput.className = 'form-control mb-2';
        imageInput.style.width = 'calc(100% - 20px)';
        imageInput.onchange = function(e) {
            if (e.target.files[0]) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    const img = document.createElement('img');
                    img.src = event.target.result;
                    img.style.width = '100%';
                    img.style.height = '100%';
                    img.style.objectFit = 'contain';
                    
                    const imgContainer = imageWrapper.querySelector('.image-container');
                    if (imgContainer) {
                        imgContainer.innerHTML = '';
                        imgContainer.appendChild(img);
                    }
                    
                    updateLayoutData();
                };
                reader.readAsDataURL(e.target.files[0]);
            }
        };
        
        const imageContainer = document.createElement('div');
        imageContainer.className = 'image-container';
        imageContainer.style.height = 'calc(100% - 100px)';
        imageContainer.style.overflow = 'hidden';
        
        if (section.content) {
            const img = document.createElement('img');
            img.src = section.content;
            img.style.width = '100%';
            img.style.height = '100%';
            img.style.objectFit = 'contain';
            imageContainer.appendChild(img);
        }
        
        const captionInput = document.createElement('input');
        captionInput.type = 'text';
        captionInput.className = 'form-control mt-2';
        captionInput.placeholder = 'Image caption...';
        captionInput.value = section.caption || '';
        captionInput.oninput = function() {
            updateLayoutData();
        };
        
        imageWrapper.appendChild(imageInput);
        imageWrapper.appendChild(imageContainer);
        imageWrapper.appendChild(captionInput);
        imageWrapper.appendChild(contentDragHandle);
        imageWrapper.appendChild(resizeHandle);
        contentDiv.appendChild(imageWrapper);
        
        // Initialize interact.js for the image content
        initializeContentInteract(imageWrapper, section.id, 'image');
        
    } else if (section.type === 'quote') {
        // Create quote content wrapper
        const quoteWrapper = document.createElement('div');
        quoteWrapper.className = 'quote-content-wrapper';
        quoteWrapper.id = `content-${section.id}`;
        
        // Set initial size if exists
        if (section.contentSize) {
            quoteWrapper.style.width = section.contentSize.width;
            quoteWrapper.style.height = section.contentSize.height;
        }
        
        // Add drag handle for quote content
        const contentDragHandle = document.createElement('div');
        contentDragHandle.className = 'content-drag-handle';
        contentDragHandle.innerHTML = '<i class="fas fa-arrows-alt"></i>';
        
        // Add resize handle for quote content
        const resizeHandle = document.createElement('div');
        resizeHandle.className = 'quote-resize-handle';
        resizeHandle.innerHTML = '<i class="fas fa-expand-alt" style="font-size: 8px; color: white;"></i>';
        
        const quoteText = document.createElement('div');
        quoteText.contentEditable = true;
        quoteText.style.fontSize = '18px';
        quoteText.style.fontStyle = 'italic';
        quoteText.style.padding = '15px';
        quoteText.style.borderLeft = '4px solid #007bff';
        quoteText.style.background = '#f8f9fa';
        quoteText.style.height = 'calc(100% - 60px)';
        quoteText.style.overflow = 'auto';
        quoteText.textContent = section.content || 'Enter quote text here...';
        quoteText.oninput = function() {
            updateLayoutData();
        };
        
        const authorInput = document.createElement('input');
        authorInput.type = 'text';
        authorInput.className = 'form-control mt-2';
        authorInput.placeholder = 'Quote author...';
        authorInput.value = section.author || '';
        authorInput.oninput = function() {
            updateLayoutData();
        };
        
        quoteWrapper.appendChild(quoteText);
        quoteWrapper.appendChild(authorInput);
        quoteWrapper.appendChild(contentDragHandle);
        quoteWrapper.appendChild(resizeHandle);
        contentDiv.appendChild(quoteWrapper);
        
        // Initialize interact.js for the quote content
        initializeContentInteract(quoteWrapper, section.id, 'quote');
    }
    
    sectionDiv.appendChild(dragHandle);
    sectionDiv.appendChild(deleteBtn);
    sectionDiv.appendChild(typeLabel);
    sectionDiv.appendChild(titleDiv);
    sectionDiv.appendChild(contentDiv);
    
    column.appendChild(sectionDiv);
}

// Initialize interact.js for content (text, images, quotes)
function initializeContentInteract(element, sectionId, type) {
    if (interactInstances[sectionId]) {
        interactInstances[sectionId].unset();
    }
    
    interactInstances[sectionId] = interact(element)
        .draggable({
            listeners: {
                start(event) {
                    element.classList.add('dragging');
                },
                move(event) {
                    const x = (parseFloat(element.getAttribute('data-x')) || 0) + event.dx;
                    const y = (parseFloat(element.getAttribute('data-y')) || 0) + event.dy;
                    
                    element.style.transform = `translate(${x}px, ${y}px)`;
                    
                    element.setAttribute('data-x', x);
                    element.setAttribute('data-y', y);
                },
                end(event) {
                    element.classList.remove('dragging');
                    updateLayoutData();
                }
            },
            modifiers: [
                interact.modifiers.restrictRect({
                    restriction: 'parent',
                    endOnly: true
                })
            ]
        })
        .resizable({
            edges: { 
                left: false, 
                right: `.${type}-resize-handle`, 
                bottom: `.${type}-resize-handle`, 
                top: false 
            },
            listeners: {
                move(event) {
                    element.style.width = `${event.rect.width}px`;
                    element.style.height = `${event.rect.height}px`;
                    
                    // Update Quill editor height if exists
                    const editor = quillEditors[sectionId];
                    if (editor) {
                        editor.container.style.height = `calc(100% - 42px)`;
                    }
                    
                    // Update image container height
                    const imageContainer = element.querySelector('.image-container');
                    if (imageContainer) {
                        imageContainer.style.height = `calc(100% - 100px)`;
                    }
                    
                    // Update quote text height
                    const quoteText = element.querySelector('div[contenteditable="true"]');
                    if (quoteText) {
                        quoteText.style.height = `calc(100% - 60px)`;
                    }
                },
                end(event) {
                    updateLayoutData();
                }
            },
            modifiers: [
                interact.modifiers.restrictSize({
                    min: { width: 150, height: 100 }
                })
            ],
            inertia: true
        });
    
    // Reset transform on double click
    element.ondblclick = function() {
        element.style.transform = 'translate(0px, 0px)';
        element.removeAttribute('data-x');
        element.removeAttribute('data-y');
        element.style.width = '100%';
        element.style.height = 'auto';
        updateLayoutData();
    };
}

// Update layout data from current DOM
function updateLayoutData() {
    const columns = document.querySelectorAll('.newspaper-column');
    layoutData.columns = [];
    
    columns.forEach((column, colIndex) => {
        const columnData = {
            id: column.id,
            sections: []
        };
        
        const sections = column.querySelectorAll('.draggable-item');
        sections.forEach((section, sectionIndex) => {
            const sectionId = section.id;
            const contentWrapper = section.querySelector('.text-content-wrapper, .image-content-wrapper, .quote-content-wrapper');
            
            const sectionData = {
                id: sectionId,
                type: section.dataset.type,
                title: section.querySelector('.section-title')?.textContent || '',
                contentSize: {
                    width: contentWrapper?.style.width || '100%',
                    height: contentWrapper?.style.height || 'auto'
                },
                contentPosition: {
                    x: parseFloat(contentWrapper?.getAttribute('data-x')) || 0,
                    y: parseFloat(contentWrapper?.getAttribute('data-y')) || 0
                }
            };
            
            if (section.dataset.type === 'text') {
                const editor = quillEditors[sectionId];
                if (editor) {
                    sectionData.content = editor.root.innerHTML;
                }
            } else if (section.dataset.type === 'image') {
                const img = section.querySelector('img');
                sectionData.content = img ? img.src : '';
                const captionInput = section.querySelector('input[type="text"]');
                sectionData.caption = captionInput ? captionInput.value : '';
            } else if (section.dataset.type === 'quote') {
                const quoteText = section.querySelector('div[contenteditable="true"]');
                sectionData.content = quoteText ? quoteText.textContent : '';
                const authorInput = section.querySelector('input[type="text"]');
                sectionData.author = authorInput ? authorInput.value : '';
            }
            
            columnData.sections.push(sectionData);
        });
        
        layoutData.columns.push(columnData);
    });
    
    // Update hidden field
    document.getElementById('layoutData').value = JSON.stringify(layoutData);
    
    // Also update main content field with all text content
    let allContent = '';
    layoutData.columns.forEach(column => {
        column.sections.forEach(section => {
            if (section.type === 'text') {
                allContent += `<h3>${section.title}</h3>${section.content}`;
            }
        });
    });
    document.getElementById('content').value = allContent;
}

// Add new column
document.getElementById('addColumnBtn').onclick = function() {
    const columnId = 'col' + (layoutData.columns.length + 1);
    layoutData.columns.push({
        id: columnId,
        sections: []
    });
    initializeNewspaper();
};

// Add new text section
document.getElementById('addTextSectionBtn').onclick = function() {
    const sectionId = 'section' + Date.now();
    const column = document.querySelector('.newspaper-column');
    if (column) {
        const columnContent = column.querySelector('.column-content');
        if (columnContent) {
            const section = {
                id: sectionId,
                type: 'text',
                content: 'New text section...',
                title: 'New Text Section',
                contentSize: { width: '100%', height: '250px' },
                contentPosition: { x: 0, y: 0 }
            };
            addSectionToColumn(columnContent, section, 0, 0);
            updateLayoutData();
        }
    }
};

// Add new image section
document.getElementById('addImageSectionBtn').onclick = function() {
    const sectionId = 'section' + Date.now();
    const column = document.querySelector('.newspaper-column');
    if (column) {
        const columnContent = column.querySelector('.column-content');
        if (columnContent) {
            const section = {
                id: sectionId,
                type: 'image',
                content: '',
                title: 'Image Section',
                contentSize: { width: '300px', height: '200px' },
                contentPosition: { x: 0, y: 0 }
            };
            addSectionToColumn(columnContent, section, 0, 0);
            updateLayoutData();
        }
    }
};

// Add new quote section
document.getElementById('addQuoteSectionBtn').onclick = function() {
    const sectionId = 'section' + Date.now();
    const column = document.querySelector('.newspaper-column');
    if (column) {
        const columnContent = column.querySelector('.column-content');
        if (columnContent) {
            const section = {
                id: sectionId,
                type: 'quote',
                content: 'Enter your quote here...',
                title: 'Quote',
                author: '',
                contentSize: { width: '100%', height: '180px' },
                contentPosition: { x: 0, y: 0 }
            };
            addSectionToColumn(columnContent, section, 0, 0);
            updateLayoutData();
        }
    }
};

// Form submission handler
document.querySelector('form').onsubmit = function(e) {
    updateLayoutData();
    return true;
};

// Initialize on load
document.addEventListener('DOMContentLoaded', function() {
    initializeNewspaper();
    updateLayoutData();
});
</script>