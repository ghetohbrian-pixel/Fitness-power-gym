# FITNESS POWER GYM — GitHub Pages edition

This is a static website made with HTML, CSS and JavaScript. It can be hosted using GitHub Pages.

## Files
- `index.html` — the website content
- `style.css` — colours, layout and responsive design
- `script.js` — mobile menu, plan selection and enquiry form
- `images/` — place your gym photographs here

## Add your photographs
Copy your own photographs into the `images` folder and use these exact names:
- `gym-hero.jpg` — main homepage background
- `about-gym.jpg` — About section
- `weights.jpg` — weight training service
- `cardio.jpg` — cardio service
- `training.jpg` — personal training service
- `gallery-1.jpg`, `gallery-2.jpg`, `gallery-3.jpg` — gallery
- `contact-gym.jpg` — contact section background

If you do not have the photos yet, the page still displays its dark background colours. Use JPG images and keep image file sizes reasonably small.

## Set the gym email
Open `script.js` and replace:
`YOUR-GYM-EMAIL@example.com`
with the real email address that should receive enquiries.

## Publish with GitHub Pages
1. Sign in to GitHub and open your `fitness-power-gym` repository.
2. Choose **Add file → Upload files**.
3. Upload `index.html`, `style.css`, `script.js`, and `README.md`, plus the `images` folder.
4. Commit the changes to the `main` branch.
5. Open the repository's **Settings**.
6. Select **Pages** from the left menu.
7. Under **Build and deployment**, choose **Deploy from a branch**.
8. Select branch **main** and folder **/(root)**, then click **Save**.
9. Wait a few minutes. GitHub will show your website address in the Pages section.

## Important limitations
GitHub Pages hosts static files only. This version does not run PHP or connect to MySQL. It does not create real member accounts, save registrations, provide an admin dashboard, or process payments. The enquiry form opens the visitor's email application after you add the gym email address. For real account registration, stored enquiries, M-Pesa payments, or an admin dashboard, connect a secure backend service or use PHP/MySQL hosting.

## Test on your computer
You can double-click `index.html` to open it in Chrome. You do not need XAMPP for this static version.
