import { expect, test } from 'e2e';

test.describe('greeting', { tags: ['greeting'] }, () => {
  test.beforeEach(async ({ app, screen }) => {
    await app.open('/');
    await screen.getByRole('heading', 'Greeting').waitFor();
  });

  const messages = {
    required: 'The name field is required.',
    tooLong: 'The name field must not be greater than 100 characters.',
  };
  // The server picks the greeting from its Asia/Tokyo clock (app/Services/Greeter).
  const greetsForTimeOfDay =
    '画面に表示された挨拶は英語で書かれており、{name} 宛てで、送信時の東京の時間帯に合った内容になっている。' +
    '送信時刻は東京時間で {sentFrom} から {sentTo} の間。' +
    '時間帯は、朝が 05:00〜11:59、昼が 12:00〜17:59、夜が 18:00〜22:59、' +
    '深夜（眠そうな挨拶）が 23:00〜04:59。';
  const tokyoTime = (at: Date) =>
    at.toLocaleTimeString('en-GB', { timeZone: 'Asia/Tokyo', hourCycle: 'h23' });

  test('shows no greeting before a name is sent', async ({ screen }) => {
    await expect(screen.getByRole('textbox', 'Name')).toHaveValue('');
    await expect(screen.getByRole('status')).toHaveCount(0);
  });

  test('greets the submitted name for the time of day', async ({ agent, screen }) => {
    const sentFrom = new Date();

    await agent.act('「Name」欄に {name} を入力して「Send」ボタンを押す', { params: { name: 'Taro' } });

    await screen.getByRole('status').filter({ hasText: /Taro$/ }).waitFor();
    await agent.assert(greetsForTimeOfDay, {
      params: { name: 'Taro', sentFrom: tokyoTime(sentFrom), sentTo: tokyoTime(new Date()) },
    });
  });

  test('replaces the greeting when another name is sent', async ({ screen }) => {
    const name = screen.getByRole('textbox', 'Name');
    const greeting = screen.getByRole('status');
    await name.fill('Taro');
    await screen.getByRole('button', 'Send').tap();
    await greeting.filter({ hasText: /Taro$/ }).waitFor();

    await name.fill('Hanako');
    await screen.getByRole('button', 'Send').tap();

    await expect(greeting).toContainText('Hanako');
    await expect(greeting).not.toContainText('Taro');
  });

  test('accepts a name of 100 characters', async ({ screen }) => {
    const longest = 'a'.repeat(100);
    await screen.getByRole('textbox', 'Name').fill(longest);

    await screen.getByRole('button', 'Send').tap();

    await expect(screen.getByRole('status')).toContainText(longest);
  });

  test('rejects an empty name', async ({ screen }) => {
    await screen.getByRole('button', 'Send').tap();

    await expect(screen.getByText(messages.required)).toBeVisible();
    await expect(screen.getByRole('status')).toHaveCount(0);
  });

  test('rejects a whitespace-only name', async ({ screen }) => {
    await screen.getByRole('textbox', 'Name').fill('   ');

    await screen.getByRole('button', 'Send').tap();

    await expect(screen.getByText(messages.required)).toBeVisible();
    await expect(screen.getByRole('status')).toHaveCount(0);
  });

  test('rejects a name of 101 characters', async ({ screen }) => {
    await screen.getByRole('textbox', 'Name').fill('a'.repeat(101));

    await screen.getByRole('button', 'Send').tap();

    await expect(screen.getByText(messages.tooLong)).toBeVisible();
    await expect(screen.getByRole('status')).toHaveCount(0);
  });

  test('greets a valid name sent after a rejected one', async ({ screen }) => {
    await screen.getByRole('button', 'Send').tap();
    await screen.getByText(messages.required).waitFor();

    await screen.getByRole('textbox', 'Name').fill('Taro');
    await screen.getByRole('button', 'Send').tap();

    await expect(screen.getByRole('status')).toContainText('Taro');
    await expect(screen.getByText(messages.required)).toHaveCount(0);
  });
});
