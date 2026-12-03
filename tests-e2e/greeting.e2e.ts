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

  test('shows no greeting before a name is sent', async ({ screen }) => {
    await expect(screen.getByRole('textbox', 'Name')).toHaveValue('');
    await expect(screen.getByRole('status')).toHaveCount(0);
  });

  test('greets the submitted name', async ({ screen }) => {
    await screen.getByRole('textbox', 'Name').fill('Taro');

    await screen.getByRole('button', 'Send').tap();

    await expect(screen.getByRole('status')).toHaveText('hello Taro');
  });

  test('replaces the greeting when another name is sent', async ({ screen }) => {
    const name = screen.getByRole('textbox', 'Name');
    const greeting = screen.getByRole('status');
    await name.fill('Taro');
    await screen.getByRole('button', 'Send').tap();
    await greeting.filter({ hasText: /^hello Taro$/ }).waitFor();

    await name.fill('Hanako');
    await screen.getByRole('button', 'Send').tap();

    await expect(greeting).toHaveText('hello Hanako');
  });

  test('accepts a name of 100 characters', async ({ screen }) => {
    const longest = 'a'.repeat(100);
    await screen.getByRole('textbox', 'Name').fill(longest);

    await screen.getByRole('button', 'Send').tap();

    await expect(screen.getByRole('status')).toHaveText(`hello ${longest}`);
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

    await expect(screen.getByRole('status')).toHaveText('hello Taro');
    await expect(screen.getByText(messages.required)).toHaveCount(0);
  });
});
