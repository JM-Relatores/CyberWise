<div class="search-bar">
    <input type="text" id="searchInput" placeholder="Search lessons...">
    <div class="navigation">
        <span id="searchCount"></span>
        <button id="prevBtn">↑</button>
        <button id="nextBtn">↓</button>
    </div>
</div>

<style>
/* Search Bar Styles */
.search-bar {
    position: relative;
    top: auto;
    left: 0;
    margin-left: 20px;
    margin-top: 12px;
    margin-bottom: 10px;
    z-index: 2000;
    display: flex;
    align-items: center;
    width: auto;
    max-width: 300px;
}

.search-bar input {
    padding: 5px;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    width: 180px;
}

.search-bar .navigation {
    display: flex;
    align-items: center;
    margin-left: 5px;
}

.search-bar #searchCount {
    font-size: 12px;
    margin-right: 3px;
    white-space: nowrap;
}

.search-bar button {
    padding: 5px;
    border: none;
    border-radius: 5px;
    background-color: #FC6A0A;
    color: white;
    cursor: pointer;
    margin-left: 3px;
}

.search-bar button:hover {
    background-color: rgb(211, 37, 6);
}

.highlight {
    background-color: yellow;
    color: black;
}
</style>

<script>
/* Your JavaScript code for search bar functionality */
let currentIndex = 0;
let highlights = [];
let originalContainerContent = '';
let searchBar = null;

document.addEventListener('DOMContentLoaded', function() {
    originalContainerContent = document.querySelector('.container').innerHTML;
    searchBar = document.querySelector('.search-bar');
    makeSearchBarScrollable();
});

document.getElementById('searchInput').addEventListener('focus', makeSearchBarSticky);
document.getElementById('searchInput').addEventListener('blur', function() {
    if (this.value.trim() === '') {
        makeSearchBarScrollable();
    }
});

document.getElementById('searchInput').addEventListener('input', function() {
    const searchText = this.value.trim();
    if (searchText === '') {
        document.querySelector('.container').innerHTML = originalContainerContent;
        document.getElementById('searchCount').innerText = '';
        highlights = [];
        return;
    }
    document.querySelector('.container').innerHTML = originalContainerContent;
    searchAndHighlight(searchText);
});

document.getElementById('prevBtn').addEventListener('click', () => navigateHighlight(-1));
document.getElementById('nextBtn').addEventListener('click', () => navigateHighlight(1));

function makeSearchBarSticky() {
    searchBar.style.position = 'sticky';
    searchBar.style.top = '70px';
    searchBar.style.zIndex = '1001';
}

function makeSearchBarScrollable() {
    searchBar.style.position = 'relative';
    searchBar.style.top = 'auto';
    searchBar.style.zIndex = '2000';
}

function searchAndHighlight(searchText) {
    const containerElement = document.querySelector('.container');
    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = originalContainerContent;
    function traverseAndHighlight(node) {
        if (node.nodeType === 3) {
            const text = node.nodeValue;
            const lowerText = text.toLowerCase();
            const lowerSearchText = searchText.toLowerCase();
            if (lowerText.includes(lowerSearchText)) {
                const parts = [];
                let lastIndex = 0;
                let startIndex = lowerText.indexOf(lowerSearchText, lastIndex);
                while (startIndex !== -1) {
                    parts.push(document.createTextNode(text.substring(lastIndex, startIndex)));
                    const highlightSpan = document.createElement('mark');
                    highlightSpan.className = 'highlight';
                    highlightSpan.appendChild(document.createTextNode(
                        text.substring(startIndex, startIndex + searchText.length)
                    ));
                    parts.push(highlightSpan);
                    lastIndex = startIndex + searchText.length;
                    startIndex = lowerText.indexOf(lowerSearchText, lastIndex);
                }
                if (lastIndex < text.length) {
                    parts.push(document.createTextNode(text.substring(lastIndex)));
                }
                const fragment = document.createDocumentFragment();
                parts.forEach(part => fragment.appendChild(part));
                node.parentNode.replaceChild(fragment, node);
                return true;
            }
            return false;
        } else if (node.nodeType === 1) {
            const childNodes = Array.from(node.childNodes);
            let modified = false;
            childNodes.forEach(child => {
                if (traverseAndHighlight(child)) {
                    modified = true;
                }
            });
            return modified;
        }
        return false;
    }
    traverseAndHighlight(tempDiv);
    containerElement.innerHTML = tempDiv.innerHTML;
    highlights = Array.from(document.querySelectorAll('.highlight'));
    updateSearchCount();
    if (highlights.length > 0) {
        currentIndex = 0;
        scrollToHighlight(highlights[0]);
    }
}

function navigateHighlight(direction) {
    if (highlights.length === 0) return;
    currentIndex = (currentIndex + direction + highlights.length) % highlights.length;
    updateSearchCount();
    scrollToHighlight(highlights[currentIndex]);
}

function scrollToHighlight(element) {
    element.scrollIntoView({
        behavior: 'smooth',
        block: 'center'
    });
}

function updateSearchCount() {
    const countElement = document.getElementById('searchCount');
    if (highlights.length > 0) {
        countElement.innerText = `${currentIndex + 1} of ${highlights.length}`;
    } else {
        countElement.innerText = 'No matches';
    }
}
</script>
