import random
from playwright.sync_api import sync_playwright

def test_daily_task_creation():
    with sync_playwright() as p:
        # Open the browser
        browser = p.chromium.launch(headless=False, slow_mo=500)
        page = browser.new_page()
        
        # Generate a random number between 1000 and 9999
        random_id = random.randint(1000, 9999)
        # Create a unique task name every time we run the test
        task_name = f"Training on Jupiter Printer {random_id}"
        
        # 1. Go to the front page
        page.goto("http://localhost/daily-task/index.php?page=front")
        page.wait_for_timeout(1500)
        
        # 2. Force click the links and wait for the menus to load
        page.get_by_role("link", name="TaskFlow").click(force=True)
        page.wait_for_timeout(1500)
        page.get_by_role("link", name="📝 Daily Tasks").click(force=True)
        page.wait_for_timeout(1500)
        
        # 3. Fill out the task form
        page.locator("input[name=\"task_date\"]").fill("2026-08-10")
        page.locator("select[name=\"ticket_type\"]").select_option("Training")
        page.locator("select[name=\"printer\"]").select_option("Jupiter")
        
        # Use the random task_name variable here instead of hardcoded text
        page.get_by_role("textbox", name="e.g. Mars Sanity Check").fill(task_name)
        
        page.get_by_role("textbox", name="e.g. v1.2.3").fill("BR11: 6.40.0.1259.")
        page.get_by_role("spinbutton", name="0").fill("5")
        page.get_by_role("textbox", name="e.g. 192.168.1.5").fill("10.44.15.2012")
        page.get_by_role("textbox", name="https://jira.yourcompany.com/").fill("https://hp-testrail.external.hp.com/index.php?/onboarding")
        
        # 4. Add the task and WAIT for the popup to appear
        page.get_by_role("button", name="+ Add Task").click()
        page.wait_for_timeout(2000)
        
        # 5. Update test cases and mark as Done
        # NEW: Find a div that contains BOTH the task name AND the input box!
        new_task_card = page.locator("div").filter(has_text=task_name).filter(has=page.locator("input[name=\"done_test_cases\"]")).last
        
        # Now we only interact with elements INSIDE that specific card!
        new_task_card.locator("input[name=\"done_test_cases\"]").click()
        new_task_card.locator("input[name=\"done_test_cases\"]").fill("5")
        new_task_card.locator("input[name=\"done_test_cases\"]").press("Enter")
        page.wait_for_timeout(2000)
        new_task_card.get_by_role("button", name="➡ Done").click()
        page.wait_for_timeout(2000)
        
        # 6. Go to History to verify the task was saved
        page.get_by_role("link", name="📜 History").click()
        page.wait_for_timeout(1500)
        page.get_by_text("August 2026", exact=True).click()
        page.wait_for_timeout(1000)
        page.get_by_role("button", name="📅 Week 2 View Tasks →").click()
        
        # Wait for the website to completely finish loading the data from the database
        page.wait_for_load_state("networkidle")
        page.wait_for_timeout(2000) 
        
        # 7. ASSERTION: Verify the NEW random task name exists in the HTML!
        print(f"Looking for task: {task_name}")
        # count() checks how many times the text appears in the HTML. > 0 means it found it!
        assert page.get_by_text(task_name).count() > 0
        print(f"\n✅ Test Passed! Task created: {task_name}")
        
        # Wait 3 seconds so we can see the success
        page.wait_for_timeout(3000)
        
        # Close the browser
        browser.close()

# Run the test
test_daily_task_creation()