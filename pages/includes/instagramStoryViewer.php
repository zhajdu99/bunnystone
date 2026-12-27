<?php
$storyViewerStories = $storyViewerStories ?? [];
$storyViewerHighlights = $storyViewerHighlights ?? [];
?>

<!-- INSTAGRAM STORY VIEWER -->
<div id="instagramStoryViewer" class="instagram-story-viewer">
    <div class="instagram-story-viewer-inner">

        <div
            class="instagram-story-progress"
            id="instagramStoryProgress"
        ></div>

        <button
            type="button"
            class="instagram-story-close"
            id="instagramStoryClose"
            aria-label="Bezárás"
        >
            &times;
        </button>

        <div class="instagram-story-viewer-content">

            <img
                src=""
                alt=""
                id="instagramStoryImage"
                class="instagram-story-viewer-image"
            >

            <div
                id="instagramStoryDescription"
                class="instagram-story-viewer-description"
            ></div>

        </div>
    </div>
</div>

<script>
    const instagramStoryViewerStories = <?php
        echo json_encode(
            array_values($storyViewerStories),
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );
    ?>;
    const instagramStoryViewerHighlights = <?php
    echo json_encode(
        array_values($storyViewerHighlights),
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );
?>;
</script>

<script src="/js/instagramStoryViewer.js"></script>