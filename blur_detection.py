import cv2
import sys

def is_blurry(image_path):
    img = cv2.imread(image_path, cv2.IMREAD_GRAYSCALE)
    if img is None:
        return "Error: Could not read image"

    laplacian_var = cv2.Laplacian(img, cv2.CV_64F).var()
    
    return "Uploaded image is BLUR" if laplacian_var < 500 else "Uploaded image is VALID"

if __name__ == "__main__":
    if len(sys.argv) > 1:
        print(is_blurry(sys.argv[1]))
    else:
        print("Error: No image path provided")
