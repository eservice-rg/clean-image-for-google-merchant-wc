const { chromium } = require('playwright');
const { execFileSync } = require('node:child_process');
const fs = require('node:fs');
const assert = require('node:assert/strict');

function wp(...args) {
  return execFileSync('wp', args, {encoding:'utf8',stdio:['ignore','pipe','inherit']});
}
(async () => {
  fs.mkdirSync('screenshots', {recursive:true});
  const browser = await chromium.launch({headless:true});
  const page = await browser.newPage({viewport:{width:1366,height:900}});
  async function login(p, user) {
    await p.route('**/*', route => {
      const url = new URL(route.request().url());
      return url.hostname === 'localhost' || url.hostname === '127.0.0.1' ? route.continue() : route.abort();
    });
    try {
      await p.goto('http://localhost:8888/wp-login.php?redirect_to='+encodeURIComponent('http://localhost:8888/wp-admin/index.php'), {waitUntil:'domcontentloaded'});
      await p.locator('#user_login').fill(user);
      await p.locator('#user_pass').fill('password');
      await p.locator('#wp-submit').click();
      await p.waitForLoadState('domcontentloaded');
      console.log('After login:', p.url());
      await p.goto('http://localhost:8888/wp-admin/index.php', {waitUntil:'domcontentloaded'});
      if (p.url().includes('wp-login.php')) {
        throw new Error('WordPress login failed: '+(await p.locator('body').innerText()).slice(0,1000));
      }
      await p.locator('#wpadminbar').waitFor({timeout:30000});
    } catch (e) {
      await p.screenshot({path:'screenshots/login-diagnostic-'+user+'.png',fullPage:true}).catch(()=>{});
      console.error('Login state:', p.url(),(await p.locator('body').innerText().catch(()=>'' )).slice(0,1000));
      throw e;
    }
  }
  await login(page,'admin');
  await page.goto('http://localhost:8888/wp-admin/admin.php?page=wcmai-dashboard',{waitUntil:'domcontentloaded'});
  const skip = page.locator('#skip_activation');
  if (await skip.isVisible()) {
    await skip.click();
    await page.waitForLoadState('domcontentloaded');
  }
  for (const language of ['en','it']) {
    wp('option','update','wcmai_ui_language',language);
    await page.goto('http://localhost:8888/wp-admin/admin.php?page=wcmai-dashboard', {waitUntil:'domcontentloaded'});
    await page.locator('.wcmai-pro-offer').waitFor();
    assert.equal(await page.locator('.wcmai-pro-offer').count(),1);
    await page.goto('http://localhost:8888/wp-admin/admin.php?page=wcmai-guide#feed',{waitUntil:'domcontentloaded'});
    assert.equal(await page.locator('#feed .wcmai-feed-example').count(),5);
    assert.ok((await page.locator('#feed h2').innerText()).includes(language==='it' ? 'Hai preparato' : 'Images ready'));
    for(const item of await page.locator('#feed .wcmai-feed-example').all()){
      await item.locator('summary').focus();
      await page.keyboard.press('Enter');
      await item.locator('img').scrollIntoViewIfNeeded();
      await item.locator('img').evaluate(img=>img.decode());
    }
    await page.goto('http://localhost:8888/wp-admin/admin.php?page=wcmai-dashboard',{waitUntil:'domcontentloaded'});
    const offer = await page.locator('.wcmai-pro-offer').innerText();
    assert.ok(offer.includes(language==='it' ? 'Scopri le opzioni PRO' : 'Explore PRO options'));
    const link = page.locator('.wcmai-pro-offer a');
    assert.equal(await link.getAttribute('href'),'https://checkout.freemius.com/plugin/22267/plan/37252/');
    await page.screenshot({path:'screenshots/plugin-dashboard-'+language+'.png',fullPage:true});
    wp('eval', 'delete_user_meta(1, "wcmai_pro_notice_dismissed");');
    await page.goto('http://localhost:8888/wp-admin/index.php',{waitUntil:'domcontentloaded'});
    const notice = page.locator('.notice-info').filter({hasText: language==='it' ? 'Clean Image: strumenti PRO facoltativi' : 'Clean Image: optional PRO tools'});
    assert.equal(await notice.count(),1);
    await page.screenshot({path:'screenshots/wp-dashboard-'+language+'.png',fullPage:true});
    await notice.getByRole('link',{name:language==='it'?'Nascondi definitivamente':'Dismiss permanently'}).click();
    await page.waitForURL('**/wp-admin/index.php', {timeout:30000,waitUntil:'domcontentloaded'});
    await page.reload();
    assert.equal(await page.locator('.notice-info').filter({hasText:'Clean Image:'}).count(),0);
    await page.screenshot({path:'screenshots/wp-dashboard-dismissed-'+language+'.png',fullPage:true});
    await page.goto('http://localhost:8888/wp-admin/admin.php?page=wcmai-dashboard',{waitUntil:'domcontentloaded'});
    assert.equal(await page.locator('.wcmai-pro-offer').count(),1);
    await page.goto('http://localhost:8888/wp-admin/plugins.php');
    assert.equal(await page.locator('.notice-info').filter({hasText:'Clean Image:'}).count(),0);
    const pluginRow=page.locator('tr[data-plugin="clean-image-for-google-merchant-wc/clean-image-for-google-merchant-wc.php"]');
    assert.equal(await pluginRow.count(),1);
    assert.equal(await pluginRow.locator('.row-actions a').filter({hasText:/upgrade|passa a pro/i}).count(),1);
    assert.ok(await page.locator('#adminmenu a').filter({hasText:/^(Upgrade|Passa a PRO)$/i}).count() <= 1);
    await page.screenshot({path:'screenshots/plugins-'+language+'.png',fullPage:true});
  }
  wp('user','create','qa-second','qa-second@example.test','--role=administrator','--user_pass=password');
  const second=await browser.newPage({viewport:{width:1366,height:900}});
  await login(second,'qa-second');
  await second.goto('http://localhost:8888/wp-admin/index.php');
  assert.equal(await second.locator('.notice-info').filter({hasText:'Clean Image:'}).count(),1);
  const denied=await second.request.get('http://localhost:8888/wp-admin/admin-post.php?action=wcmai_dismiss_pro');
  assert.equal(denied.status(),403);
  await second.reload();
  assert.equal(await second.locator('.notice-info').filter({hasText:'Clean Image:'}).count(),1);
  await second.screenshot({path:'screenshots/second-admin-notice.png',fullPage:true});
  await browser.close();
  console.log('Bilingual dashboard, single offer, checkout URL, per-user persistent dismiss: PASS');
})().catch(err=>{console.error(err);process.exit(1)});
