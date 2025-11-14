describe("Registration Form - Negative Scenario", () => {

    it("Should show error when Last Name is missing", () => {

        cy.visit("http://localhost:8000/registration/index.php");

        cy.get("input[name='first_name']").type("John");
        cy.get("input[name='email']").type("john@gmail.com");
        cy.get("input[name='phone']").type("+919876543210");

        cy.get("input[name='gender'][value='Male']").check({ force: true });

        cy.get("select[name='country']").select("India");
        cy.get("select[name='state']").select("Telangana");
        cy.get("select[name='city']").select("Hyderabad");

        cy.get("input[name='password']").type("StrongPass@123");
        cy.get("input[name='confirm_password']").type("StrongPass@123");

        cy.get("#terms").check({ force: true });

        // 👉 Enable button manually for testing
        cy.get("#submitBtn").then(btn => {
            btn[0].removeAttribute("disabled");
        });

        cy.get("#submitBtn").click();

        // Validate inline error
        cy.get("input[name='last_name']")
            .next(".error")
            .should($el => {
                expect($el.text()).to.match(/This field is required|Last Name/);
            });

        // Validate red border
        cy.get("input[name='last_name']")
            .should("have.css", "border-color")
            .and(value => {
                expect(value).to.match(/rgb\(255, 0, 0\)|red/);
            });

        cy.screenshot("error-state");
    });

});
