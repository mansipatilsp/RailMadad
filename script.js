

//Displaying images uploaded by users
// Get DOM elements
const grievanceForm = document.getElementById('grievance-form');
const imageUpload = document.getElementById('image-upload');
const grievanceDescription = document.getElementById('grievance-description');
const complaintTypeSelect = document.getElementById('type-of-complaint');

// Initialize storage for complaints
const complaintsData = {};
document.getElementById("upload-button").addEventListener("click", function (event) {
    event.preventDefault(); // Prevent default form submission

    let fileInput = document.getElementById("image-upload");
    let file = fileInput.files[0];

    if (!file) {
        alert("Please select an image to upload.");
        return;
    }

    let formData = new FormData();
    formData.append("image", file);

    fetch("upload.php", { // Send to PHP script in htdocs
        method: "POST",
        body: formData,
    })
    .then(response => response.json())
    .then(data => {
        alert(data.message); // Show response in an alert
    })
    .catch(error => console.error("Error:", error));
});

// Function to open a new window and display complaints
function openComplaintWindow() {
  const complaintWindow = window.open('', 'Complaints', 'width=1000,height=600');
  const styles = `
 <style>
      body {ss
        font-family: Arial, sans-serif;
        font-color: white;
        margin: 20px;
      }
      h2 {
        text-align: left;
        margin: 20px 0 10px;
      }
      .type-section {
        margin-bottom: 40px;
      }
      .complaints {
        display: flex;
        overflow-x: auto;
        scroll-behavior: smooth;
        gap: 10px;
        padding: 10px;
        border: 1px solid #ccc;
        background-color: maroon;
      }
      .complaint {
        flex: none;
        text-align: center;
      }
      .complaint img {
        max-width: 300px;
        max-height: 300px;
        display: block;
        margin: 0 auto 5px;
        border: 1px solid #ccc;
      }
      .complaint p {
        font-size: 14px;
        margin: 0;
      }
    </style>
  `;

  // Generate HTML content for the new window
  let content = '<!DOCTYPE html><html><head><title>Complaints</title>' + styles + '</head><body>';
  for (const type in complaintsData) {
    content += `
      <div class="type-section">
        <h2>${type}</h2>
        <div class="complaints">
          ${complaintsData[type]
            .map(
              (complaint) => `
            <div class="complaint">
              <img src="${complaint.imageSrc}" alt="Complaint Image">
              <p><strong>Description:</strong> ${complaint.description}</p>
            </div>
          `
            )
            .join('')}
        </div>
      </div>
    `;
  }
  content += '</body></html>';

  // Write content to the new window
  complaintWindow.document.write(content);
  complaintWindow.document.close();
}

// Function to store and update complaints
function addComplaint(type, description, imageSrc) {
  if (!complaintsData[type]) {
    complaintsData[type] = [];
  }
  // Add the new complaint at the front
  complaintsData[type].unshift({ description, imageSrc });
  openComplaintWindow(); // Open or update the complaint window
}

// Handle form submission
grievanceForm.addEventListener('submit', (event) => {
  event.preventDefault();

  const file = imageUpload.files[0];
  const description = grievanceDescription.value;
  const selectedComplaint = complaintTypeSelect.value;

  if (!file) {
    alert('Please upload an image.');
    return;
  }

  const reader = new FileReader();
  reader.onload = function (e) {
    const imageSrc = e.target.result;
    addComplaint(selectedComplaint, description, imageSrc);
  };

  reader.readAsDataURL(file);
});

