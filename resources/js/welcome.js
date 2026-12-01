function init() {
    const modal = document.querySelector('#featuresModal');
    const btn = document.querySelector('#learnMoreBtn');
    const closeBtn = document.querySelector('.close-btn');


    if (!modal || !btn || !closeBtn) return;


    btn.addEventListener('click', function() {
        modal.style.display = 'block';
    });


    closeBtn.addEventListener('click', function() {
        modal.style.display = 'none';
    });


    window.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    });


    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal.style.display === 'block') {
            modal.style.display = 'none';
        }
    });
}

init();
