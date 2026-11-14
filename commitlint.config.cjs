// Conventional Commits (PLAN §10.2). Scopes map to changelog audiences:
// `api` changes also go to the customer API changelog; `admin`/`portal` show in "What's new".
module.exports = {
  extends: ['@commitlint/config-conventional'],
  rules: {
    'scope-enum': [1, 'always', ['api', 'admin', 'portal', 'feed', 'docs', 'deps', 'ci', 'release']],
    'subject-case': [0],
  },
};
