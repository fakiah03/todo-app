# AI Usage & Disclosure Log
Entry 1: Authentication System
AI Tool Used: Gemini
1. The intent
I asked Gemini to make the interface for the log in and sign up to be more user friendly and fun to look.
2. The interaction
“Make the interface be more interactive and lovelier but don’t change the original coding”
3. The Output and verification
It gave me the code that can be change and add to make the interface more interactive. Then, I tested the code, and it worked.

Entry 2 : Redesign and polish the administration workstation dashboard layout
AI Tool Used: ChatGPT
1. The Intent
I prompted ChatGPT to redesign and polish the administration workstation dashboard layout.
2. The Interaction
“Analyze the current Admin Workstation Terminal interface layout. Provide suggestions and CSS/HTML template styling to make it more interactive, visually organized, and modern, without changing our functional backend database structure or logic."
3. The Output and verification
It will generate updated interface layout structures and designs. I implemented the suggested visual styling adjustments and thoroughly tested all dashboard data bindings and verifying that read queries correctly fetched operational totals and that routing integrity remained completely unbroken during data state manipulation
Entry 3 
AI Tool Used: Google Antigravity / Gemini
 1. The intent: To solve a complex system design problem: handling parcels that arrive with incomplete names or for students who have not yet registered an account in the system. 
2. The interaction: I asked the AI to propose a workflow that would allow staff to register these unverified parcels without breaking the database constraints or requiring a schema overhaul. We discussed the logic of using a dummy "UNASSIGNED" placeholder account and how to later link the parcel to the correct student.
 3. The Output and verification: The AI wrote the JavaScript for a toggle switch on the registration form and the backend PHP logic to assign unverified parcels to the dummy account while bypassing email notifications. I verified the output by executing a manual test case (TC-002) to ensure the system accepted the unassigned parcel, displayed a warning badge on the staff table, and successfully linked it to a real student upon collection.
