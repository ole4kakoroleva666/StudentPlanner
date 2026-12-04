function init() {
    const modal = document.querySelector('#featuresModal');
    const btn = document.querySelector('#learnMoreBtn');
    const closeBtn = document.querySelector('.close-btn');


    if (!modal || !btn || !closeBtn) return;


    btn.addEventListener('click', function() {
        modal.hidden = false;
    });


    closeBtn.addEventListener('click', function() {
        modal.hidden = true;
    });


    window.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.hidden = true;
        }
    });


    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !modal.hidden) {
            modal.hidden = true;
        }
    });
}

init();
