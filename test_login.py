import pytest
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC
from selenium.webdriver.chrome.options import Options

URL = "http://127.0.0.1:8000/login"

@pytest.fixture
def driver():
    options = Options()
    # Hapus tanda komentar di bawah jika ingin browser Chrome terlihat terbuka saat praktikum:
    # options.add_argument("--headless=new")
    options.add_argument("--headless=new")  # Default: berjalan di background agar cepat dan stabil
    options.add_argument("--no-sandbox")
    options.add_argument("--disable-dev-shm-usage")
    d = webdriver.Chrome(options=options)
    d.get(URL)
    yield d
    d.quit()

def login_action(driver, email, password):
    email_field = WebDriverWait(driver, 10).until(
        EC.visibility_of_element_located((By.ID, "email"))
    )
    email_field.clear()
    if email:
        email_field.send_keys(email)

    pass_field = driver.find_element(By.ID, "password")
    pass_field.clear()
    if password:
        pass_field.send_keys(password)

    submit_button = driver.find_element(By.CSS_SELECTOR, "form button")
    submit_button.click()

@pytest.mark.parametrize(
    "email,password,expected",
    [
        ("admin@sobikos.com", "admin123", "success"),
        ("admin@sobikos.com", "passwordsalah", "error"),
        ("tidakterdaftar@sobikos.com", "admin123", "error"),
    ],
    ids=["TC-01", "TC-02", "TC-03"],
)
def test_login(driver, email, password, expected):
    login_action(driver, email, password)

    if expected == "success":
        WebDriverWait(driver, 10).until(lambda d: "/login" not in d.current_url)
        assert "/login" not in driver.current_url
    else:
        # Menunggu halaman memuat ulang respon error dan tetap di /login
        WebDriverWait(driver, 10).until(lambda d: "/login" in d.current_url)
        assert "/login" in driver.current_url
