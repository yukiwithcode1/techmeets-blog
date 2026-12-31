/* global cy, describe, it */
describe('記事一覧', () => {
  it('APIが返した記事が、一覧に表示される', () => {
    // 本物のAPIの代わりに、決まったデータを返す
    cy.intercept('GET', '**/api/posts*', {
      statusCode: 200,
      body: {
        data: [
          { id: 1, title: 'テスト記事', content: '本文です', user: { name: '山田' }, created_at: '2026-01-01' },
        ],
      },
    }).as('getPosts')

    cy.visit('/')
    cy.wait('@getPosts')
    cy.contains('テスト記事')
  })

  it('フォームから投稿すると、タイトルが送られる', () => {
    cy.intercept('GET', '**/api/posts*', { body: { data: [] } })
    cy.intercept('POST', '**/api/posts', {
      statusCode: 201,
      body: { data: { id: 2, title: 'Cypressの投稿', content: '本文', user: { name: '山田' }, created_at: '2026-01-02' } },
    }).as('createPost')

    cy.visit('/')
    cy.get('input[placeholder="タイトル"]').type('Cypressの投稿', { delay: 150 })
    cy.get('textarea[placeholder="本文"]').type('本文', { delay: 150 })
    cy.get('button[type="submit"]').click()
    cy.wait('@createPost').its('request.body.title').should('eq', 'Cypressの投稿')
  })
})
