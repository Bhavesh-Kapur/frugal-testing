describe("Registration Form - Positive Scenario", () => {

    it("Should submit the form successfully with valid data", () => {

        // 1. Launch the web page
        cy.visit("http://localhost:8000/registration/index.php");

        // 2. Fill form with valid fields
        cy.get("input[name='first_name']").type("John");
        cy.get("input[name='last_name']").type("Doe");
        cy.get("input[name='email']").type("john.doe@gmail.com");
        cy.get("input[name='phone']").type("+919876543210");

        // Age
        cy.get("input[name='age']").type("25");

        // Gender
        cy.get("input[name='gender'][value='Male']").check({ force: true });

        // Address
        cy.get("input[name='address']").type("123 Test Street");

        // Country / State / City
        cy.get("select[name='country']").select("India");
        cy.get("select[name='state']").select("Telangana");
        cy.get("select[name='city']").select("Hyderabad");

        // Passwords (must match)
        cy.get("input[name='password']").type("StrongPass@123");
        cy.get("input[name='confirm_password']").type("StrongPass@123");

        // 3. Terms & Conditions
        cy.get("#terms").check({ force: true });

        // 4. Submit the form
        cy.get("#submitBtn").click();

        // 5. Success message validation
        cy.get("#successMsg")
            .should("be.visible")
            .and("contain.text", "Registration Successful");

        // 5b. Optional PHP success page (if redirect)
        cy.location("pathname").then(path => {
            if (path.includes("submit.php")) {
                cy.contains("Registration Successful").should("be.visible");
            }
        });

        // 5c. Ensure form fields reset (index.html success alert case)
        cy.get("input[name='first_name']").should("have.value", "");
        cy.get("input[name='last_name']").should("have.value", "");
        cy.get("input[name='email']").should("have.value", "");
        cy.get("input[name='phone']").should("have.value", "");
        cy.get("input[name='password']").should("have.value", "");
        cy.get("input[name='confirm_password']").should("have.value", "");
        cy.get("#terms").should("not.be.checked");

        // 6. Screenshot
        cy.screenshot("success-state");
    });
});
