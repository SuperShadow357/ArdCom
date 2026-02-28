function initProductSearch() {
    const input = document.getElementById('product-search');
    const btn = document.getElementById('product-search-btn');
    const components = Array.from(document.querySelectorAll('.component'));
    const noResults = document.getElementById('no-results');
    const catButtons = Array.from(document.querySelectorAll('.category-btn'));
    let selectedCategory = 'all';

    function setActiveButton(cat){
        catButtons.forEach(b => b.classList.toggle('active', b.dataset.cat === cat));
    }

    function filter(){
        const q = (input.value || '').trim().toLowerCase();
        components.forEach(c => {
            const title = (c.querySelector('.component-title')?.textContent || '').toLowerCase();
            const matchesText = q === '' || title.includes(q);
            const cat = (c.dataset.category || '').toLowerCase();
            const matchesCat = selectedCategory === 'all' || (cat && cat.includes(selectedCategory));
            c.style.display = (matchesText && matchesCat) ? '' : 'none';
        });
        if (noResults) {
            const visibleCount = components.filter(c => c.style.display !== 'none').length;
            noResults.style.display = visibleCount === 0 ? 'block' : 'none';
        }
    }

    if (btn){ btn.addEventListener('click', function(){ filter(); if (input) input.value = ''; }); }
    if (input){
        input.addEventListener('keydown', function(e){
            if (e.key === 'Enter'){
                e.preventDefault();
                filter();
                input.value = '';
            }
        });
    }

    catButtons.forEach(b => {
        b.addEventListener('click', ()=>{
            selectedCategory = b.dataset.cat || 'all';
            setActiveButton(selectedCategory);
            filter();
        });
    });
};