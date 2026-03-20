const api = useApi();

export const getBlog = async () => {
  const res = await api("blog");
  return res;
};

export const getBlogBySlug = async (slug: string) => {
  const res = await api(`blog/${slug}`);
  return res;
};
