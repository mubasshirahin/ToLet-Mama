# Security Policy

## Reporting a vulnerability

Please **don't open a public issue** for security problems. Report them privately to the maintainer, [@mubasshirahin](https://github.com/mubasshirahin).

Include:
- The affected endpoint or page
- Steps to reproduce
- The potential impact (for example, access to another user's data or ID documents)

You'll get a response within 7 days.

## Scope

Of particular interest:
- Bypassing the university email requirement for student accounts
- Accessing identity documents or admin endpoints without admin rights
- Editing or deleting another owner's listings
- Forging Google sign-in tokens

The security design is described in [docs/06-architecture.md](docs/06-architecture.md#65-security-design).
