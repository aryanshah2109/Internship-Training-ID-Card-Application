# Coding Standards

Language-agnostic rules for humans and AI coding agents.

**Core rule:** code is read far more often than it is written. Never trade readability for fewer lines.

**Keywords:** MUST = required. SHOULD = default, deviate only with a reason.

**Precedence:** language syntax and official style guide > project formatter/linter > this file > personal taste.

---

## 1. Spacing and Layout (highest priority)

### 1.1 One thing per line

- MUST write one statement per line.
- MUST NOT chain statements with `;` or `,` to save space.
- MUST NOT put a condition and its body on the same line.
- MUST expand blocks fully, even one-line `if`, `for`, and `catch` blocks.
- SHOULD NOT nest ternaries or comprehensions.

### 1.2 Blank lines

| Where | Blank lines |
|---|---|
| Between top-level functions or classes | 2 (1 if the language convention says so) |
| Between methods in a class | 1 |
| Between logical steps inside a function | 1 |
| After the import block | 1 to 2 |
| Between import groups | 1 |
| Before a `return` that follows other logic | 1 |
| Before a comment that starts a new step | 1 |
| Directly after an opening brace or before a closing brace | 0 |
| Anywhere, consecutive | never more than 2 |

### 1.3 Paragraph rule

A function body MUST read as short paragraphs, typically in this order:

1. Validate inputs
2. Prepare data
3. Do the work
4. Handle the result
5. Return

Each paragraph SHOULD be about 2 to 7 lines. Separate paragraphs with one blank line.

Keep tightly related lines together. A blank line after every line is as unreadable as none.

### 1.4 Horizontal spacing

- MUST put spaces around assignment, comparison, arithmetic, and logical operators: `total = price * quantity`
- MUST put a space after commas and after `:` in key-value pairs.
- MUST NOT pad inside parentheses or brackets: `call(a, b)`, not `call( a, b )`
- MUST NOT column-align assignments with extra spaces. It creates noisy diffs.
- MUST use one indent style per project (default: 4 spaces).

### 1.5 Line length and wrapping

- SHOULD keep lines within 80 to 100 characters.
- When a call, list, or object does not fit, put **one item per line**.
- Use trailing commas where the language allows them.
- Break long boolean expressions into named variables.
- Put each step of a long method chain on its own line.

### 1.6 Example

**Bad**

```python
def checkout(u,items,c=None):
    if not u or not items: return None
    t=sum(i.price*i.qty for i in items);d=t*c.rate if c and c.active else 0
    o=Order(user=u,items=items,total=t-d);db.add(o);db.commit();send_mail(u.email,o);return o
```

**Good**

```python
def checkout(user, items, coupon=None):
    if not user or not items:
        return None

    subtotal = sum(item.price * item.quantity for item in items)

    discount = 0
    if coupon and coupon.active:
        discount = subtotal * coupon.rate

    order = Order(
        user=user,
        items=items,
        total=subtotal - discount,
    )

    db.add(order)
    db.commit()

    send_mail(user.email, order)

    return order
```

---

## 2. Naming

| Item | Rule | Good | Bad |
|---|---|---|---|
| Variables | Noun that states the content | `active_users` | `data`, `x`, `tmp2` |
| Functions | Verb + object | `calculate_total` | `total`, `do_stuff` |
| Booleans | `is`, `has`, `can`, `should` prefix | `is_valid` | `flag` |
| Classes and types | Singular noun | `InvoiceParser` | `ManageInvoices` |
| Constants | Upper snake case, unless the language differs | `MAX_RETRIES` | `3` inline |
| Collections | Plural | `orders` | `order_list_data` |
| Units | Include them in the name | `timeout_seconds` | `timeout` |

- MUST follow the language's casing convention (`snake_case`, `camelCase`, `PascalCase`).
- MUST NOT use unclear abbreviations. Common ones (`id`, `url`, `db`) are fine.
- Single letters are allowed only for short loop indices and math formulas.
- Use one word per concept: do not mix `fetch`, `get`, and `retrieve`.

---

## 3. File and Project Structure

```text
project/
├── src/            # application code, grouped by feature
│   ├── auth/
│   └── billing/
├── tests/          # mirrors src/
├── docs/
├── scripts/        # one-off and automation scripts
├── config/
├── .env.example    # variable names only, no secrets
├── .gitignore
└── README.md
```

- SHOULD give each file one responsibility.
- SHOULD review any file over about 300 lines for splitting.
- SHOULD group by feature once the project outgrows a few files.
- AVOID catch-all files such as `utils` or `helpers`.

**Order within a file**

1. File description (if needed)
2. Imports: standard library, third-party, local
3. Constants and configuration
4. Types and classes
5. Public functions
6. Private helpers
7. Entry point

Adjust the order where the language requires definition before use.

---

## 4. Functions and Control Flow

- One function, one job.
- SHOULD stay under about 40 lines.
- SHOULD take 4 parameters or fewer. Otherwise pass an object.
- Use early returns to limit nesting to 3 levels.
- Replace magic numbers and strings with named constants.
- Avoid hidden side effects and mutable global state.

---

## 5. Comments and Documentation

- Explain **why**, not what.
- Document public functions: purpose, inputs, outputs, errors.
- Delete commented-out code.
- Format TODOs with context: `TODO(owner): reason`
- Update comments in the same change as the code.

---

## 6. Error Handling and Security

- MUST NOT silently swallow errors.
- Catch specific errors, not everything.
- Include useful context in error messages.
- MUST validate external input.
- MUST NOT hardcode or log secrets.
- Use parameterized queries.

---

## 7. Testing and Version Control

- Add tests for new behavior and bug fixes.
- Cover edge cases: empty, null, boundary, invalid.
- Keep commits small, with one logical change each.
- Write imperative commit messages: `Add coupon validation`
- Keep reformatting commits separate from logic changes.

---

## 8. Rules for AI Agents

- MUST NOT compress code to make a response or diff shorter.
- MUST NOT minify, one-line, or merge statements in source files.
- MUST match the existing project style before applying this file.
- MUST NOT reformat code unrelated to the task.
- MUST run the project formatter and linter, if available.

**Checklist before finishing**

- [ ] One statement per line
- [ ] Logical steps separated by blank lines
- [ ] Long calls wrapped one item per line
- [ ] Names are descriptive
- [ ] No nesting deeper than 3 levels
- [ ] No secrets, dead code, or silent error handling

---

## References

- [PEP 8 (Python)](https://peps.python.org/pep-0008/)
- [Google Style Guides](https://google.github.io/styleguide/)
- [Effective Go](https://go.dev/doc/effective_go)

The numeric limits here (line, function, file, and paragraph size) are team conventions, not universal standards.
