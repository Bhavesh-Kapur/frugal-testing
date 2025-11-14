describe("Form Logic Validation - Automation Flow C", () => {

    beforeEach(() => {
        cy.visit("http://localhost:8000/registration/index.php");
    });

    it("Validates form logic without dynamic country/state JS", () => {

        // 1️⃣ Country dropdown works (but does NOT change states)
        cy.get("select[name='country']").select("USA");
        cy.get("select[name='country']").should("have.value", "USA");

        cy.get("select[name='state']")
            .find("option:selected")
            .should("have.text", "Telangana");   // default

        // Back to India
        cy.get("select[name='country']").select("India");
        cy.get("select[name='country']").should("have.value", "India");

        // 2️⃣ State selection works (but does NOT change cities)
        cy.get("select[name='state']").select("Maharashtra");
        cy.get("select[name='city']")
            .find("option:selected")
            .should("have.text", "Hyderabad");  // default city

        // Select Telangana again
        cy.get("select[name='state']").select("Telangana");

        // 3️⃣ Password strength validation
        cy.get("#password").type("abc");
        cy.get("#password").next(".error").should("contain.text", "Weak");

        cy.get("#password").clear().type("Strong12");
        cy.get("#password").next(".error").should("contain.text", "Medium");

        cy.get("#password").clear().type("StrongPass@123");
        cy.get("#password").next(".error").should("contain.text", "Strong");

        // 4️⃣ Wrong Confirm Password
        cy.get("#confirm_password").type("Wrong123");
        cy.get("#confirm_password")
            .next(".error")
            .should("contain.text", "Passwords do not match");

        cy.get("#submitBtn").should("be.disabled");

        // Fix confirm password
        cy.get("#confirm_password").clear().type("StrongPass@123");

        // 5️⃣ Fill remaining required fields
        cy.get("#first_name").type("John");
        cy.get("#last_name").type("Doe");
        cy.get("#email").type("john@gmail.com");
        cy.get("#phone").type("+919876543210");

        cy.get("input[value='Male']").check({ force: true });
        cy.get("#terms").check({ force: true });

        cy.get("#submitBtn").should("not.be.disabled");

        cy.screenshot("form-logic-validation");
    });

});
