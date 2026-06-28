<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Loop over all buttons with wave-text class
        document.querySelectorAll('.wave-text').forEach(function(textElement) {
            const textContent = textElement.innerText;
            textElement.innerHTML = ''; // Clear the text content

            // Split the text into individual letters and wrap each letter in a span, including spaces
            for (let i = 0; i < textContent.length; i++) {
                const letter = document.createElement('span');
                // Check if it's a space and treat it as a span too
                if (textContent[i] === " ") {
                    letter.innerHTML = "&nbsp;"; // Non-breaking space for styling
                } else {
                    letter.innerText = textContent[i];
                }
                textElement.appendChild(letter);
            }

            // Apply wave animation with delays for each letter
            const letters = textElement.querySelectorAll('span');
            letters.forEach((letter, index) => {
                letter.style.animationDelay = `${index * 0.2}s`;
                letter.style.opacity = 1;
            });
        });
    });
</script>
