// Check if on complaints page and load complaints
document.addEventListener("DOMContentLoaded", function () {
    const complaintsContainer = document.getElementById("complaints-container");

    // Ensure complaintsContainer exists
    if (!complaintsContainer) return;

    // Retrieve stored complaints
    const complaintsData = JSON.parse(localStorage.getItem("complaints")) || {};

    complaintsContainer.innerHTML = ""; // Clear existing content

    for (const type in complaintsData) {
        const section = document.createElement("div");
        section.classList.add("type-section");

        // Properly formatted category heading
        const heading = document.createElement("h2");
        heading.classList.add("complaint-heading");
        heading.textContent = type;

        // Create a scrollable container for complaints
        const complaintsDiv = document.createElement("div");
        complaintsDiv.classList.add("complaints-scroll");

        complaintsData[type].forEach(complaint => {
            const complaintDiv = document.createElement("div");
            complaintDiv.classList.add("complaint");
            complaintDiv.innerHTML = `
                <img src="${complaint.imageSrc}" alt="Complaint Image">
                <p><strong class="description-text">Description:</strong> ${complaint.description}</p>
            `;
            complaintsDiv.appendChild(complaintDiv);
        });

        // Append everything properly
        section.appendChild(heading);
        section.appendChild(complaintsDiv);
        complaintsContainer.appendChild(section);
    }
});

// Function to store and update complaints
function addComplaint(type, description, imageSrc) {
    let complaintsData = JSON.parse(localStorage.getItem("complaints")) || {};

    if (!complaintsData[type]) {
        complaintsData[type] = [];
    }

    complaintsData[type].unshift({ description, imageSrc });

    // Store updated complaints in localStorage
    localStorage.setItem("complaints", JSON.stringify(complaintsData));

    // Redirect to complaints page
    window.location.href = "complaint.html";
}

// Handle form submission
const grievanceForm = document.getElementById("grievance-form");
if (grievanceForm) {
    grievanceForm.addEventListener("submit", (event) => {
        event.preventDefault();

        const imageUpload = document.getElementById("image-upload");
        const grievanceDescription = document.getElementById("grievance-description");
        const complaintTypeSelect = document.getElementById("type-of-complaint");

        const file = imageUpload.files[0];
        const description = grievanceDescription.value;
        const selectedComplaint = complaintTypeSelect.value;

        if (!file) {
            alert("Please upload an image.");
            return;
        }

        const reader = new FileReader();
        reader.onload = function (e) {
            const imageSrc = e.target.result;
            addComplaint(selectedComplaint, description, imageSrc);
        };

        reader.readAsDataURL(file);
    });
}

// ===== CSS Styling Added for Scrollable Image Display and Proper Category Headings =====
const styles = document.createElement("style");
styles.innerHTML = `
    body {
        font-family: Arial, sans-serif;
        margin: 20px;
        color: white;
        background-color: white;
    }
    .complaint-heading {
        font-size: 24px;
        font-weight: bold;
        color: black;
        margin: 20px 0;
        padding: 10px 15px;
        background-color: white;
        border-bottom: 2px solid maroon;
        display: inline-block;
    }
    .type-section {
        margin-bottom: 40px;
        padding: 20px;
        background-color: maroon;
        border-radius: 10px;
    }
    .complaints-scroll {
        display: flex;
        overflow-x: auto;  /* Enables horizontal scrolling */
        scroll-behavior: smooth;
        gap: 15px;
        padding: 10px;
        white-space: nowrap; /* Keeps items in a single row */
        border: 2px solid #ccc;
        background-color: maroon;
        border-radius: 10px;
    }
    .complaint {
        flex: 0 0 auto; /* Prevents complaints from wrapping */
        width: 250px;
        text-align: center;
        background-color: white;
        padding: 10px;
        border-radius: 5px;
        box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
    }
    .complaint img {
        width: 100%;
        height: 200px; /* Ensures uniform image size */
        object-fit: cover;
        border-radius: 5px;
    }
    .description-text {
        color: black;
        font-size: 14px;
        font-weight: bold;
    }
`;
document.head.appendChild(styles);


