// admin.js

document.addEventListener('DOMContentLoaded', function () {

    const rowsList = document.getElementById('rows-list');
    const addRowBtn = document.getElementById('add-row');
    const hiddenField = document.getElementById('blocks_builder_data');

    function getPreviewHtml(type, content = '') {
        switch (type) {
            case 'h1': return `<h1 class="block-preview">${content || 'Heading 1'}</h1>`;
            case 'h2': return `<h2 class="block-preview">${content || 'Heading 2'}</h2>`;
            case 'h3': return `<h3 class="block-preview">${content || 'Heading 3'}</h3>`;
            case 'h4': return `<h4 class="block-preview">${content || 'Heading 4'}</h4>`;
            case 'h5': return `<h5 class="block-preview">${content || 'Heading 5'}</h5>`;
            case 'h6': return `<h6 class="block-preview">${content || 'Heading 6'}</h6>`;
            case 'p': return `<p class="block-preview">${content || 'Paragraph text...'}</p>`;
            case 'button': return `<button class="block-preview btn btn-primary">${content || 'Button'}</button>`;
            case 'img': return content ? `<img src="${content}" class="img-fluid block-preview">` : `<button type="button" class="select-image button">Select Image</button>`;
            default: return `<span class="block-preview">${content}</span>`;
        }
    }

    function updateHiddenField() {
        const rows = [];
        document.querySelectorAll('#rows-list > li.row-item').forEach(rowEl => {
            const rowData = {
                direction: rowEl.querySelector('.row-direction').value,
                justify: rowEl.querySelector('.row-justify').value,
                align: rowEl.querySelector('.row-align').value,
                blocks: []
            };
            rowEl.querySelectorAll('.block-item').forEach(blockEl => {
                rowData.blocks.push({
                    type: blockEl.querySelector('.block-type').value,
                    content: blockEl.querySelector('.block-content').value,
                    col: blockEl.querySelector('.block-col').value
                });
            });
            rows.push(rowData);
        });
        hiddenField.value = JSON.stringify(rows);
    }

    // Add Row
    addRowBtn.addEventListener('click', function () {
        const rowItem = document.createElement('li');
        rowItem.className = 'row-item';
        rowItem.innerHTML = `
            <button type="button" class="remove-row">× Remove Row</button>
            <div class="row-controls">
                <label>Flex Direction:
                    <select class="row-direction"><option value="row">Row</option><option value="column">Column</option></select>
                </label>
                <label>Justify:
                    <select class="row-justify"><option value="start">Start</option><option value="center">Center</option><option value="end">End</option><option value="between">Between</option><option value="around">Around</option></select>
                </label>
                <label>Align:
                    <select class="row-align"><option value="start">Start</option><option value="center">Center</option><option value="end">End</option><option value="stretch">Stretch</option></select>
                </label>
            </div>
            <ul class="blocks-list"></ul>
            <button type="button" class="button add-block">+ Add Block</button>
        `;
        rowsList.appendChild(rowItem);
        updateHiddenField();
    });

    // Event delegation
    rowsList.addEventListener('click', function (e) {
        const target = e.target;

        // Remove row
        if (target.classList.contains('remove-row')) {
            target.closest('.row-item').remove();
            updateHiddenField();
        }

        // Add block
        if (target.classList.contains('add-block')) {
            const blocksList = target.previousElementSibling;
            const blockItem = document.createElement('li');
            blockItem.className = 'block-item';
            blockItem.innerHTML = `
                <select class="block-type">
                    <option value="h1">H1</option>
                    <option value="h2">H2</option>
                    <option value="h3">H3</option>
                    <option value="h4">H4</option>
                    <option value="h5">H5</option>
                    <option value="h6">H6</option>
                    <option value="p">Paragraph</option>
                    <option value="img">Image</option>
                    <option value="button">Button</option>
                </select>
                <input type="text" class="block-content" placeholder="Content or URL">
                <select class="block-col">
                    <option value="col-12">Full width</option>
                    <option value="col-6">Half width</option>
                    <option value="col-4">One-third</option>
                </select>
                <div class="block-preview-container">${getPreviewHtml('h1')}</div>
                <button type="button" class="remove-block">× Remove</button>
            `;
            blocksList.appendChild(blockItem);
            updateHiddenField();
        }

        // Remove block
        if (target.classList.contains('remove-block')) {
            target.closest('.block-item').remove();
            updateHiddenField();
        }

        // Image selector
        if (target.classList.contains('select-image')) {
            e.preventDefault();
            const blockEl = target.closest('.block-item');
            const frame = wp.media({ title: 'Select Image', button: { text: 'Use' }, multiple: false });
            frame.on('select', function () {
                const attachment = frame.state().get('selection').first().toJSON();
                blockEl.querySelector('.block-content').value = attachment.url;
                blockEl.querySelector('.block-preview-container').innerHTML = getPreviewHtml('img', attachment.url);
                updateHiddenField();
            });
            frame.open();
        }
    });

    // Input & select change events
    rowsList.addEventListener('input', function (e) {
        if (e.target.classList.contains('block-content')) {
            const blockEl = e.target.closest('.block-item');
            const type = blockEl.querySelector('.block-type').value;
            blockEl.querySelector('.block-preview-container').innerHTML = getPreviewHtml(type, e.target.value);
            updateHiddenField();
        }
    });

    rowsList.addEventListener('change', function (e) {
        const blockEl = e.target.closest('.block-item');
        if (blockEl && (e.target.classList.contains('block-type') || e.target.classList.contains('block-col'))) {
            const type = blockEl.querySelector('.block-type').value;
            const content = blockEl.querySelector('.block-content').value;
            blockEl.querySelector('.block-preview-container').innerHTML = getPreviewHtml(type, content);
            updateHiddenField();
        }
        if (e.target.closest('.row-item')) {
            updateHiddenField();
        }
    });



    document.addEventListener("DOMContentLoaded", function() {
    const pageContent = document.getElementById("pageContent");
    const addRowBtn = document.getElementById("addRowBtn");

    // Add a new row
    addRowBtn.addEventListener("click", function() {
        const row = document.createElement("div");
        row.classList.add("row", "editor-row");

        const controls = document.createElement("div");
        controls.classList.add("mb-2");
        controls.innerHTML = `
            <button class="btn btn-sm btn-secondary me-1 addGridBtn">Add Grid</button>
            <button class="btn btn-sm btn-danger removeRowBtn">Remove Row</button>
        `;

        row.appendChild(controls);
        pageContent.appendChild(row);
    });

    // Delegate clicks for grids and blocks
    pageContent.addEventListener("click", function(e) {
        // Add Grid
        if (e.target.classList.contains("addGridBtn")) {
            const col = document.createElement("div");
            col.classList.add("col-md-4", "editor-grid");

            col.innerHTML = `
                <button class="btn btn-sm btn-primary mb-2 addBlockBtn">Add Block</button>
                <button class="btn btn-sm btn-danger mb-2 removeGridBtn">Remove Grid</button>
            `;

            e.target.closest(".editor-row").appendChild(col);
        }

        // Remove Row
        if (e.target.classList.contains("removeRowBtn")) {
            e.target.closest(".editor-row").remove();
        }

        // Remove Grid
        if (e.target.classList.contains("removeGridBtn")) {
            e.target.closest(".editor-grid").remove();
        }

        // Add Block
        if (e.target.classList.contains("addBlockBtn")) {
            const block = document.createElement("div");
            block.classList.add("editor-block");
            block.contentEditable = "true";
            block.innerText = "New Block - Click to edit";
            e.target.closest(".editor-grid").appendChild(block);
        }
    });
});

});
