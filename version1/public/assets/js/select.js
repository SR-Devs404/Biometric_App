document.addEventListener('DOMContentLoaded', function () {
    const multiSelects = document.querySelectorAll('.form-multi-select');
  
    multiSelects.forEach(multiSelect => {
      const selectElement = multiSelect.previousElementSibling;
      const dropdown = multiSelect.querySelector('.form-multi-select-dropdown');
      const searchInput = dropdown.querySelector('.form-multi-select-search');
      const selectAllButton = dropdown.querySelector('.form-multi-select-select-all');
      const clearAllButton = multiSelect.querySelector('.form-multi-select-cleaner');
      const selectedTagsContainer = multiSelect.querySelector('.form-multi-select-selection');
      let placeholder = multiSelect.querySelector('.form-multi-select-placeholder');
  
      const colors = [
        '#FF6347', '#FF4500', '#FF1493', '#1E90FF', '#32CD32',
        '#FFD700', '#FF69B4', '#8A2BE2', '#6A5ACD', '#20B2AA',
        '#FF8C00', '#D2691E', '#9932CC', '#00BFFF', '#2E8B57',
        '#8B0000', '#4682B4', '#8B4513'
      ];
  
      if (!placeholder) {
        placeholder = document.createElement('span');
        placeholder.classList.add('form-multi-select-placeholder');
        placeholder.textContent = 'Select';
        selectedTagsContainer.appendChild(placeholder);
      }
  
      multiSelect.addEventListener('click', function (e) {
        e.stopPropagation();
        dropdown.classList.toggle('show');
        searchInput.focus(); // Focus the search input when opening the dropdown
      });
  
      dropdown.addEventListener('click', function (e) {
        e.stopPropagation();
      });
  
      searchInput.addEventListener('click', function (e) {
        e.stopPropagation();
      });
  
      function populateOptions(filter = '') {
        const optionsContainer = dropdown.querySelector('.form-multi-select-options');
        optionsContainer.innerHTML = '';
  
        Array.from(selectElement.options).forEach(option => {
          if (option.text.toLowerCase().includes(filter.toLowerCase()) && !option.selected) {
            const optionElement = document.createElement('div');
            optionElement.classList.add('form-multi-select-option');
            optionElement.textContent = option.text;
            optionElement.dataset.value = option.value;
  
            if (option.selected) {
              optionElement.classList.add('selected');
            }
  
            optionElement.addEventListener('click', function () {
              optionElement.classList.toggle('selected');
              option.selected = !option.selected;
              updateSelectedTags();
              populateOptions(filter);
            });
  
            optionsContainer.appendChild(optionElement);
          }
        });
  
        clearAllButton.style.display = selectElement.selectedOptions.length > 0 ? 'block' : 'none';
      }
  
      function updateSelectedTags() {
        selectedTagsContainer.innerHTML = ''; 
  
        if (selectElement.selectedOptions.length === 0) {
          placeholder = document.createElement('span');
          placeholder.classList.add('form-multi-select-placeholder');
          placeholder.textContent = 'Select...';
          selectedTagsContainer.appendChild(placeholder);
        } else {
          placeholder.style.display = 'none';
        }
  
        Array.from(selectElement.selectedOptions).forEach((option, index) => {
          const tagElement = document.createElement('div');
          tagElement.classList.add('form-multi-select-tag');
          tagElement.textContent = option.text;
  
          // Assign color
          const colorIndex = index % colors.length;
          tagElement.style.backgroundColor = colors[colorIndex];
          tagElement.style.color = '#fff';
  
          const removeButton = document.createElement('button');
          removeButton.textContent = '×';
          removeButton.addEventListener('click', function () {
            option.selected = false;
            tagElement.remove();
            updateSelectedTags(); // Update the tags and placeholder
            populateOptions(searchInput.value);
          });
  
          tagElement.appendChild(removeButton);
          selectedTagsContainer.appendChild(tagElement);
        });
  
        updateSearchDisplay();
      }
  
      function updateSearchDisplay() {
        const hasSelectedOptions = selectElement.selectedOptions.length > 0;
        multiSelect.style.height = hasSelectedOptions ? 'auto' : '40px';
      }
  
      selectAllButton.addEventListener('click', function (event) {
        event.stopPropagation();
        Array.from(selectElement.options).forEach(option => {
          option.selected = true;
        });
        updateSelectedTags();
        populateOptions(searchInput.value);
      });
  
      clearAllButton.addEventListener('click', function () {
        Array.from(selectElement.options).forEach(option => {
          option.selected = false;
        });
        updateSelectedTags();
        populateOptions(searchInput.value);
      });
  
      searchInput.addEventListener('input', function () {
        populateOptions(searchInput.value);
      });
  
      // Initialize with current selections
      updateSelectedTags();
      populateOptions(searchInput.value);
    });
  });
