const storyViewer = document.getElementById('instagramStoryViewer');
const storyImage = document.getElementById('instagramStoryImage');
const storyDescription = document.getElementById('instagramStoryDescription');
const storyProgress = document.getElementById('instagramStoryProgress');
const storyClose = document.getElementById('instagramStoryClose');

const STORY_DURATION = 5000;

let currentStories = [];
let currentStoryIndex = 0;
let storyTimer = null;


function openInstagramStories(multiID)
{
    currentStories = instagramStoryViewerStories.filter(
        story => Number(story.multiID) === Number(multiID)
    );

    if (currentStories.length === 0) {
        return;
    }

    currentStoryIndex = 0;

    storyViewer.classList.add('is-open');
    document.body.classList.add('instagram-story-viewer-open');

    showInstagramStory();
}


function openInstagramHighlight(albumID)
{
    const highlight = instagramStoryViewerHighlights.find(
        highlight =>
            Number(highlight.instagramSztoriAlbumID) ===
            Number(albumID)
    );

    if (
        !highlight ||
        !highlight.stories ||
        highlight.stories.length === 0
    ) {
        return;
    }

    currentStories = highlight.stories;
    currentStoryIndex = 0;

    storyViewer.classList.add('is-open');
    document.body.classList.add('instagram-story-viewer-open');

    showInstagramStory();
}


function showInstagramStory()
{
    clearTimeout(storyTimer);

    if (
        currentStoryIndex < 0 ||
        currentStoryIndex >= currentStories.length
    ) {
        closeInstagramStories();
        return;
    }

    const story = currentStories[currentStoryIndex];

    storyImage.src = story.kepURL;
    storyImage.alt = story.multiNev || '';

    if (
        story.leiras &&
        story.leiras.trim() !== ''
    ) {
        storyDescription.innerHTML = story.leiras;
        storyDescription.style.display = 'block';
    } else {
        storyDescription.innerHTML = '';
        storyDescription.style.display = 'none';
    }

    renderStoryProgress();

    storyTimer = setTimeout(
        nextInstagramStory,
        STORY_DURATION
    );
}


function renderStoryProgress()
{
    storyProgress.innerHTML = '';

    currentStories.forEach(function (story, index) {

        const progressContainer =
            document.createElement('div');

        progressContainer.className =
            'instagram-story-progress-item';

        const progressBar =
            document.createElement('div');

        progressBar.className =
            'instagram-story-progress-bar';

        if (index < currentStoryIndex) {
            progressBar.classList.add('completed');
        }

        if (index === currentStoryIndex) {
            progressBar.classList.add('active');
        }

        progressContainer.appendChild(progressBar);

        storyProgress.appendChild(progressContainer);
    });
}


function nextInstagramStory()
{
    currentStoryIndex++;

    if (currentStoryIndex >= currentStories.length) {
        closeInstagramStories();
        return;
    }

    showInstagramStory();
}


function closeInstagramStories()
{
    clearTimeout(storyTimer);

    storyViewer.classList.remove('is-open');
    document.body.classList.remove('instagram-story-viewer-open');

    storyImage.src = '';
    storyImage.alt = '';

    storyDescription.innerHTML = '';
    storyDescription.style.display = 'none';

    storyProgress.innerHTML = '';

    currentStories = [];
    currentStoryIndex = 0;
}


document.querySelectorAll(
    '[data-instagram-story-trigger]'
).forEach(function (storyElement) {

    storyElement.addEventListener(
        'click',
        function () {

            const multiID =
                this.dataset.multiId;

            openInstagramStories(multiID);
        }
    );
});


document.querySelectorAll(
    '[data-instagram-highlight-trigger]'
).forEach(function (highlightElement) {

    highlightElement.addEventListener(
        'click',
        function () {

            const albumID =
                this.dataset.highlightId;

            openInstagramHighlight(albumID);
        }
    );
});


storyClose.addEventListener(
    'click',
    closeInstagramStories
);


document.addEventListener(
    'keydown',
    function (event) {

        if (event.key === 'Escape') {
            closeInstagramStories();
        }
    }
);